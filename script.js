// --- Глобальные переменные ---
let selectedHallId = null;
let userBalance = parseFloat(localStorage.getItem('userBalance')) || 1000;

// --- Данные залов ---
const hallsData = [
    { "id": "dinamo", "name": "Динамо", "pricePerHour": 2000, "requiredPlayers": 12, "imageName": "dinamo", "color": "#007bff" },
    { "id": "trud", "name": "Трудовые резервы", "pricePerHour": 1700, "requiredPlayers": 12, "imageName": "trud", "color": "#17a2b8" },
    { "id": "avtot", "name": "Автотор", "pricePerHour": 3000, "requiredPlayers": 12, "imageName": "avtot", "color": "#6f42c1" },
    { "id": "yabloko", "name": "Яблочная", "pricePerHour": 1500, "requiredPlayers": 12, "imageName": "yabloko", "color": "#28a745" }
];

// --- Данные бронирований ---
let bookingsData = JSON.parse(localStorage.getItem('userBookings')) || [];

// --- Вспомогательные функции ---

function saveBookings() {
    localStorage.setItem('userBookings', JSON.stringify(bookingsData));
}

function getHallById(hallId) {
    return hallsData.find(hall => hall.id === hallId);
}

function updateBalanceDisplay() {
    const balanceElement = document.getElementById('user-balance-display');
    if (balanceElement) {
        balanceElement.innerText = `Ваш баланс: ${userBalance.toFixed(2)} руб.`;
    }
    localStorage.setItem('userBalance', userBalance);
}

// --- Функция для отображения залов ---
function loadHalls() {
    const hallsContainer = document.getElementById('halls-list-container');
    if (!hallsContainer) {
        console.error("Элемент #halls-list-container не найден!");
        return;
    }
    hallsContainer.innerHTML = ''; // Очищаем контейнер

    if (hallsData.length === 0) {
        hallsContainer.innerHTML = '<p>Залов пока нет.</p>';
        return;
    }

    hallsData.forEach(hall => {
        const hallElement = document.createElement('div');
        hallElement.classList.add('hall-item'); // Класс для стилизации
        hallElement.style.borderColor = hall.color || '#ccc'; // Используем цвет зала
        hallElement.innerHTML = `
            <h3>${hall.name}</h3>
            <p><strong>Цена:</strong> ${hall.pricePerHour} руб./час</p>
            <p><strong>Минимум игроков:</strong> ${hall.requiredPlayers}</p>
            <button onclick="viewHallDetails('${hall.id}')">Подробнее</button>
            <button onclick="openBookingModal('${hall.id}')">Забронировать</button>
        `;
        hallsContainer.appendChild(hallElement);
    });
}

// --- Функции действий с бронированием ---

function joinBooking(bookingId) {
    const bookingIndex = bookingsData.findIndex(b => b.id === bookingId);

    if (bookingIndex === -1) {
        alert("Ошибка: бронирование не найдено.");
        return;
    }

    const booking = bookingsData[bookingIndex];
    const hall = getHallById(booking.hallId);

    if (!hall) {
        alert("Ошибка: информация о зале недоступна.");
        return;
    }

    const costPerParticipant = booking.totalPrice / hall.requiredPlayers;
    const amountToDeduct = Math.round(costPerParticipant);

    if (userBalance < amountToDeduct) {
        alert(`Недостаточно средств. Для вступления необходимо ${amountToDeduct} руб. Ваш баланс: ${userBalance.toFixed(2)} руб.`);
        return;
    }

    userBalance -= amountToDeduct;
    bookingsData.splice(bookingIndex, 1); // Удаляем бронирование

    saveBookings();
    updateBalanceDisplay();
    loadBookings(); // Обновляем отображение списка бронирований

    alert(`Вы успешно вступили и оплатили ${amountToDeduct} руб. Бронирование удалено.`);
}

function cancelBooking(bookingId) {
    if (!confirm('Вы уверены, что хотите отменить это бронирование?')) {
        return;
    }

    const bookingIndex = bookingsData.findIndex(b => b.id === bookingId);

    if (bookingIndex === -1) {
        alert("Ошибка: бронирование не найдено.");
        return;
    }

    bookingsData.splice(bookingIndex, 1); // Удаляем бронирование
    saveBookings();
    loadBookings(); // Обновляем отображение списка бронирований
    alert('Бронирование успешно отменено.');
}

// --- Функция для отображения списка бронирований ---
function loadBookings() {
    const bookingsContainer = document.getElementById('bookings-container');
    if (!bookingsContainer) {
        console.error("Элемент #bookings-container не найден!");
        return;
    }
    bookingsContainer.innerHTML = ''; // Очищаем контейнер

    if (bookingsData.length === 0) {
        bookingsContainer.innerHTML = '<p class="no-bookings">У вас пока нет бронирований.</p>';
        return;
    }

    bookingsData.forEach(booking => {
        const hall = getHallById(booking.hallId);
        const hallName = hall ? hall.name : 'Неизвестный зал';
        const bookingElement = document.createElement('div');
        bookingElement.classList.add('booking-item');
        bookingElement.innerHTML = `
            <h4>${hallName}</h4>
            <p><strong>Дата:</strong> ${booking.date}</p>
            <p><strong>Время:</strong> ${booking.time}</p>
            <p><strong>Продолжительность:</strong> ${booking.durationHours} ч.</p>
            <p><strong>Участников:</strong> ${booking.participants} / ${hall ? hall.requiredPlayers : '?'}</p>
            <p><strong>Общая стоимость:</strong> ${booking.totalPrice.toFixed(1)} руб.</p>
            <div class="booking-actions">
                <button class="join-button" onclick="joinBooking('${booking.id}')">Вступить</button>
                <button class="cancel-button" onclick="cancelBooking('${booking.id}')">Отменить</button>
            </div>
        `;
        bookingsContainer.appendChild(bookingElement);
    });
}


// --- Инициализация при загрузке страницы ---
document.addEventListener('DOMContentLoaded', () => {
    updateBalanceDisplay(); // Обновляем баланс при загрузке
    loadHalls();          // Загружаем и отображаем залы
    loadBookings();       // Загружаем и отображаем бронирования
});

// --- Функции для модальных окон (нужны для бронирования) ---
// Эти функции предполагают, что у вас есть соответствующие HTML-элементы для модальных окон
function openBookingModal(hallId) {
    selectedHallId = hallId;
    // Здесь должна быть логика открытия модального окна для бронирования
    // Например, показать элемент #bookingModal, заполнить его информацией о зале
    const modal = document.getElementById('bookingModal'); // Пример ID модального окна
    const modalHallNameElement = document.getElementById('modal-hall-name'); // Пример элемента для названия зала в модале
    const hall = getHallById(hallId);

    if (modal && modalHallNameElement && hall) {
        modalHallNameElement.innerText = hall.name;
        // Здесь можно добавить поля для даты, времени, участников и т.д.
        modal.style.display = 'block'; // Показать модальное окно
    } else {
        alert("Не удалось открыть окно бронирования. Попробуйте позже.");
    }
}

function closeBookingModal() {
    const modal = document.getElementById('bookingModal'); // Пример ID модального окна
    if (modal) {
        modal.style.display = 'none'; // Скрыть модальное окно
    }
    selectedHallId = null; // Сбрасываем выбранный зал
}

// Функция для подтверждения бронирования (вызывается из модального окна)
function confirmBooking() {
    if (!selectedHallId) {
        alert("Ошибка: зал не выбран.");
        return;
    }

    // Получаем данные из полей модального окна (пример)
    const dateInput = document.getElementById('booking-date');
    const timeInput = document.getElementById('booking-time');
    const durationInput = document.getElementById('booking-duration');
    const participantsInput = document.getElementById('booking-participants');

    const bookingDate = dateInput ? dateInput.value : '';
    const bookingTime = timeInput ? timeInput.value : '';
    const durationHours = durationInput ? parseInt(durationInput.value) : 1;
    const participants = participantsInput ? parseInt(participantsInput.value) : 1;

    if (!bookingDate || !bookingTime) {
        alert("Пожалуйста, выберите дату и время.");
        return;
    }

    const hall = getHallById(selectedHallId);
    if (!hall) {
        alert("Ошибка: выбранный зал не найден.");
        return;
    }

    const totalPrice = hall.pricePerHour * durationHours;

    // Проверяем, достаточно ли баланса
    if (userBalance < totalPrice) {
        alert(`Недостаточно средств. Для бронирования необходимо ${totalPrice.toFixed(2)} руб. Ваш баланс: ${userBalance.toFixed(2)} руб.`);
        return;
    }

    // Списываем средства
    userBalance -= totalPrice;
    updateBalanceDisplay();

    // Создаем новое бронирование
    const newBooking = {
        id: Date.now().toString(), // Простой уникальный ID
        hallId: selectedHallId,
        date: bookingDate,
        time: bookingTime,
        durationHours: durationHours,
        participants: participants,
        totalPrice: totalPrice
    };

    bookingsData.push(newBooking);
    saveBookings();
    loadBookings(); // Обновляем список бронирований
    closeBookingModal(); // Закрываем модальное окно
    alert('Зал успешно забронирован!');
}


function viewHallDetails(hallId) {
    // Здесь должна быть логика для отображения деталей зала
    // Например, переход на другую страницу или открытие модального окна с деталями
    alert(`Показаны детали зала с ID: ${hallId}`);
    // Вы можете добавить более сложную логику, например, загрузку данных о конкретном зале
}

// --- Инициализация при загрузке страницы ---
document.addEventListener('DOMContentLoaded', () => {
    updateBalanceDisplay();
    loadHalls();
    loadBookings();
});

