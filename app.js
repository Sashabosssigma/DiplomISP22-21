// app.js (модифицированный)

// --- Глобальные переменные ---
let hallsInfo = {}; // Теперь это будет объект для быстрого доступа по id
let bookingsData = []; // Массив бронирований

// --- DOM элементы ---
const hallsListDiv = document.getElementById('halls-list'); // Предполагаем, что этот div есть в index.php для отображения залов
const bookingsContainer = document.getElementById('bookings-container');
const balanceDisplay = document.getElementById('user-balance-display');
const notificationArea = document.getElementById('notification-area'); // Добавим div для уведомлений

// --- Функции ---

// Функция для отображения уведомлений (успех/ошибка)
function showNotification(message, type = 'info') { // type: 'success', 'error', 'info'
    if (!notificationArea) return;

    const notification = document.createElement('div');
    notification.textContent = message;
    notification.className = `notification ${type}`; // Добавляем классы для стилизации (нужен CSS)
    
    // Очищаем предыдущие уведомления и добавляем новое
    notificationArea.innerHTML = ''; 
    notificationArea.appendChild(notification);

    // Убираем уведомление через несколько секунд
    setTimeout(() => {
        notification.remove();
    }, 5000); // 5 секунд
}

// Функция для загрузки и отображения баланса
function updateBalanceDisplay() {
    let currentBalance = parseFloat(localStorage.getItem('userBalance')) || 0;
    if (balanceDisplay) {
        balanceDisplay.textContent = `Ваш баланс: ${currentBalance.toFixed(2)} руб.`;
    }
}

// Функция для отображения залов (только список, без формы бронирования)
function displayHalls() {
    if (!hallsListDiv) return;
    hallsListDiv.innerHTML = ''; // Очищаем

    // Сортируем залы по названию для порядка
    const sortedHallIds = Object.keys(hallsInfo).sort((a, b) => 
        hallsInfo[a].name.localeCompare(hallsInfo[b].name)
    );

    if (sortedHallIds.length === 0) {
        hallsListDiv.innerHTML = '<p>Залы пока не добавлены.</p>';
        return;
    }

    sortedHallIds.forEach(hallId => {
        const hall = hallsInfo[hallId];
        const hallDiv = document.createElement('div');
        hallDiv.className = 'hall-item'; // Класс для стилизации одного зала

        let hallImageHTML = '';
        if (hall.imageName) {
            // Предполагаем, что изображения находятся в папке 'images/'
            hallImageHTML = `<img src="images/${hall.imageName}.jpg" alt="${hall.name}" width="150" style="float: left; margin-right: 15px;">`; 
        }

        hallDiv.innerHTML = `
            ${hallImageHTML}
            <h3>${hall.name}</h3>
            <p><strong>Цена:</strong> ${hall.pricePerHour} руб./час</p>
            <p><strong>Вместимость:</strong> ${hall.requiredPlayers} игроков</p>
            <p>Этот зал отлично подходит для ваших тренировок.</p>
            <div style="clear: both;"></div> <!-- Очистка float -->
            <!-- Кнопка для перехода на страницу бронирования -->
            <button class="book-button" onclick="redirectToBooking('${hallId}')">Забронировать</button>
            <hr> 
        `;
        hallsListDiv.appendChild(hallDiv);
    });
}

// Функция для перенаправления на страницу бронирования
function redirectToBooking(hallId) {
    // Перенаправляем на rent.php, передавая ID зала как GET-параметр
    window.location.href = `rent.php?hall_id=${hallId}`;
}

// Функция для отображения бронирований
function displayBookings() {
    if (!bookingsContainer) return;
    bookingsContainer.innerHTML = ''; // Очищаем

    if (bookingsData.length === 0) {
        bookingsContainer.innerHTML = '<p>Нет активных бронирований.</p>';
        return;
    }

    // Сортируем бронирования по времени начала (от новых к старым)
    bookingsData.sort((a, b) => new Date(b.startTime) - new Date(a.startTime));

    bookingsData.forEach(booking => {
        const bookingDiv = document.createElement('div');
        bookingDiv.className = 'booking-item';

        const hallName = hallsInfo[booking.hallId] ? hallsInfo[booking.hallId].name : 'Неизвестный зал';
        const startTime = new Date(booking.startTime).toLocaleString();
        const endTime = new Date(booking.endTime).toLocaleString();

        bookingDiv.innerHTML = `
            <p><strong>Зал:</strong> ${hallName}</p>
            <p><strong>Время начала:</strong> ${startTime}</p>
            <p><strong>Время окончания:</strong> ${endTime}</p>
            <p><strong>Продолжительность:</strong> ${booking.durationHours} час(ов)</p>
            <p><strong>Стоимость:</strong> ${booking.totalPrice.toFixed(0)} руб.</p>
        `;
        bookingsContainer.appendChild(bookingDiv);
    });
}


// --- Инициализация при загрузке страницы ---
document.addEventListener('DOMContentLoaded', async () => {
    updateBalanceDisplay(); // Обновляем баланс при загрузке

    // --- Обработка параметров URL после возвращения с rent.php ---
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const message = urlParams.get('message');

    if (status === 'success' && message) {
        showNotification(message, 'success');
        // Возможно, здесь нужно обновить баланс, если он тоже пришел с сервера
        // const newBalance = urlParams.get('balance');
        // if (newBalance) {
        //     localStorage.setItem('userBalance', newBalance);
        //     updateBalanceDisplay();
        // }
    } else if (status === 'error' && message) {
        showNotification(message, 'error');
    }

    // --- Загрузка данных с сервера ---
    try {
        // Предполагаем, что у вас есть файл get_data.php, который отдает JSON с залами и бронированиями
        const response = await fetch('get_data.php'); 
        if (!response.ok) {
            throw new Error(`Ошибка HTTP: ${response.status}`);
        }
        const data = await response.json();
        
        // Обработка данных залов
        if (data.halls && Array.isArray(data.halls)) {
             // Преобразуем массив залов в объект по id для удобства
            hallsInfo = data.halls.reduce((obj, hall) => {
                 if (hall.id) { // Убедимся, что у зала есть id
                    obj[hall.id] = hall;
                 }
                return obj;
            }, {});
            displayHalls(); // Отображаем залы
        } else {
            console.error("Ошибка: данные залов не получены или имеют неверный формат.");
             if (hallsListDiv) hallsListDiv.innerHTML = '<p>Ошибка загрузки залов.</p>';
        }

        // Обработка данных бронирований
        if (data.bookings && Array.isArray(data.bookings)) {
            bookingsData = data.bookings;
            displayBookings(); // Отображаем бронирования
        } else {
             console.error("Ошибка: данные бронирований не получены или имеют неверный формат.");
             if (bookingsContainer) bookingsContainer.innerHTML = '<p>Ошибка загрузки бронирований.</p>';
        }
         
    } catch (error) {
        console.error('Ошибка при загрузке данных:', error);
         if (hallsListDiv) hallsListDiv.innerHTML = '<p>Не удалось загрузить данные.</p>';
         if (bookingsContainer) bookingsContainer.innerHTML = '<p>Не удалось загрузить данные.</p>';
    }
});