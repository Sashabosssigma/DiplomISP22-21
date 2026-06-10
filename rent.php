<?php
// rent.php

// Загружаем данные
$hallsData = json_decode(file_get_contents('hallsData.json'), true) ?: [];
$bookingsData = json_decode(file_get_contents('bookingsData.json'), true) ?: [];

// Преобразуем залы в удобный массив
$hallsArray = [];
foreach ($hallsData as $hall) {
    $hallsArray[$hall['id']] = $hall;
}

// ==================== ОБРАБОТКА POST ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'message' => ''];

    $inputJson = file_get_contents('php://input');
    $postData = json_decode($inputJson, true);

    if ($postData && isset($postData['hallId']) && isset($postData['startTime']) && isset($postData['durationHours'])) {
        
        $hallId        = $postData['hallId'];
        $startTimeStr  = $postData['startTime'];
        $durationHours = (int)$postData['durationHours'];

        if (!isset($hallsArray[$hallId])) {
            $response['message'] = 'Ошибка: Выбран несуществующий зал.';
        } elseif (empty($startTimeStr) || $durationHours <= 0) {
            $response['message'] = 'Ошибка: Неверные данные времени или продолжительности.';
        } else {
            $startTime = strtotime($startTimeStr);
            $hallPrice = $hallsArray[$hallId]['pricePerHour'];
            $totalPrice = $hallPrice * $durationHours;
            $endTime = $startTime + ($durationHours * 3600);

            // Проверка конфликтов
            $isConflict = false;
            foreach ($bookingsData as $existing) {
                if ($existing['hallId'] === $hallId) {
                    $exStart = strtotime($existing['startTime']);
                    $exEnd   = strtotime($existing['endTime']);
                    if ($startTime < $exEnd && $endTime > $exStart) {
                        $isConflict = true;
                        break;
                    }
                }
            }

            if ($isConflict) {
                $response['message'] = 'Ошибка: Зал уже забронирован на это время.';
            } else {
                // Генерация уникального ID
                $bookingId = 'BK-' . date('Ymd-His') . '-' . strtoupper(substr(uniqid(), -4));

                $newBooking = [
                    'id'            => $bookingId,
                    'hallId'        => $hallId,
                    'startTime'     => date('c', $startTime),
                    'endTime'       => date('c', $endTime),
                    'durationHours' => $durationHours,
                    'totalPrice'    => $totalPrice,
                    'created_at'    => date('Y-m-d H:i:s')
                ];

                $bookingsData[] = $newBooking;

                if (file_put_contents('bookingsData.json', json_encode($bookingsData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                    $response['success'] = true;
                    $response['message'] = 'Зал успешно забронирован!';
                    $response['bookingId'] = $bookingId;
                    $response['booking'] = $newBooking;
                } else {
                    $response['message'] = 'Ошибка сохранения бронирования.';
                }
            }
        }
    } else {
        $response['message'] = 'Ошибка: Не все данные получены.';
    }
    
    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="rent.css">
    <title>Аренда Зала</title>
</head>
<body>
    

    <div class="loader-wrapper">
<aside class="container-loader">
  <article
    style="--color: rgba(48, 38, 194); --i: 12px; --d: 3.4s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 18px; --d: 6.1s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(251, 255, 0); --i: 10px; --d: 2.9s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 16px; --d: 7.8s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 14px; --d: 4.6s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(251, 255, 0); --i: 11px; --d: 3.3s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 17px; --d: 5.5s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 13px; --d: 6.7s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(251, 255, 0); --i: 19px; --d: 8.2s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 15px; --d: 9.1s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 14px; --d: 4.2s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(251, 255, 0); --i: 16px; --d: 5.8s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 10px; --d: 7.3s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 18px; --d: 6.4s"
    class="ball"
  ></article>
  <article style="--color: rgba(251, 255, 0); --i: 20px; --d: 10s" class="ball"></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 12px; --d: 3.7s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 11px; --d: 2.6s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(251, 255, 0); --i: 17px; --d: 6.9s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(48, 38, 194); --i: 13px; --d: 5.3s"
    class="ball"
  ></article>
  <article
    style="--color: rgba(251, 255, 0); --i: 19px; --d: 7.7s"
    class="ball"
  ></article>
</aside>



</div>

<!-- Ваш основной контент -->
<div class="main-content">
    <!-- Здесь ваш основной контент сайта -->
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const loader = document.querySelector('.loader-wrapper');
    const mainContent = document.querySelector('.main-content');
    
    // Функция для скрытия загрузчика
    const hideLoader = () => {
        loader.style.opacity = 0;
        setTimeout(() => {
            loader.style.display = 'none';
            mainContent.style.display = 'block';
        }, 600);
    };
    
    // Гарантированное отображение минимум 5 секунд                                           НЕ ЗАБУДЬ ПОСТАВИТЬ 3000
    const minDisplayTime = 3000; // 5 секунд
    
    // Проверяем, когда страница полностью загрузилась
    window.addEventListener('load', () => {
        // Если прошло меньше 5 секунд, ждем оставшееся время
        const startTime = Date.now();
        const delay = minDisplayTime - (Date.now() - startTime);
        
        if (delay > 0) {
            setTimeout(hideLoader, delay);
        } else {
            hideLoader();
        }
    });
    
    // На случай, если загрузка была очень быстрой
    setTimeout(() => {
        if (loader.style.display !== 'none') {
            hideLoader();
        }
    }, minDisplayTime);
});

</script>


<div class="backfon"></div>

<div class="container">

    <div class="h1-cont">
        <h1>Аренда зала</h1>
    </div>


    <div class="cont">
        <div class="price-cont">
            <p class="  "><strong>Общая стоимость аренды: <span id="total-price">0</span> руб.</strong></p>
            <div id="booking-message" class="error-message"></div>            
        </div>



        <div class="elem-cont">
            

                <div class="elem-card">
                    <label for="start-time">Время начала</label>
                    <input type="datetime-local" id="start-time" name="startTime" class="shadow__btn">        
                </div>

                <div class="elem-card" style="width:400px;">
                        <label for="hall-select">Выбор зала</label>           
                        <select id="hall-select" name="hallId" class="shadow__btn">
                            <option value="">Залы</option>
                            <?php foreach ($hallsArray as $id => $hall): ?>
                                <option value="<?= htmlspecialchars($id) ?>" 
                                        data-price="<?= htmlspecialchars($hall['pricePerHour']) ?>">
                                    <?= htmlspecialchars($hall['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    

                </div> 

                <div class="elem-card" style="margin-right:50px;">
                    <label for="duration-hours">Часы аренды</label>            
                    <input type="number" id="duration-hours" class="shadow__btn" name="durationHours" value="1" min="1">        
                </div>


        
        </div>       
        
        <div class="button-cont">
                    <button id="rent-hall-button" class="shadow__btn" style="margin-left:50px;">Арендовать</button>  
                    <a href="index.php" id="shadow__btn" class="back-button">Вернуться на главную</a>
                    <a href="cash.html" id="shadow__btn" style="text-decoration: none; margin-right:50px;">Пополнить баланс</a>
        </div>
    </div>




    


   







    



    


    


</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hallSelect = document.getElementById('hall-select');
        const startTimeInput = document.getElementById('start-time');
        const durationInput = document.getElementById('duration-hours');
        const totalPriceSpan = document.getElementById('total-price');
        const rentButton = document.getElementById('rent-hall-button');
        const messageDiv = document.getElementById('booking-message');


        

        let selectedHallPrice = 0;

        function calculateTotalPrice() {
            const duration = parseInt(durationInput.value) || 0;
            if (selectedHallPrice > 0 && duration > 0) {
                totalPriceSpan.textContent = (selectedHallPrice * duration).toFixed(2);
            } else {
                totalPriceSpan.textContent = '0.00';
            }
        }

        hallSelect.addEventListener('change', () => {
            const selectedOption = hallSelect.options[hallSelect.selectedIndex];
            selectedHallPrice = parseFloat(selectedOption.dataset.price) || 0;
            calculateTotalPrice();
        });

        durationInput.addEventListener('input', calculateTotalPrice);
        startTimeInput.addEventListener('change', calculateTotalPrice);

              // Обработчик отправки формы
        rentButton.addEventListener('click', async () => {
            const hallId = hallSelect.value;
            const startTime = startTimeInput.value;
            const durationHours = durationInput.value;

            if (!hallId || !startTime || !durationHours) {
                messageDiv.style.color = 'red';
                messageDiv.textContent = 'Пожалуйста, заполните все поля.';
                return;
            }

            const totalPrice = parseFloat(totalPriceSpan.textContent);

            // Проверка баланса на клиенте
            const currentBalance = parseFloat(localStorage.getItem('userBalance')) || 0;
            
            if (currentBalance < totalPrice) {
                messageDiv.style.color = 'red';
                messageDiv.textContent = `Недостаточно средств! Нужно: ${totalPrice} руб. Ваш баланс: ${currentBalance.toFixed(0)} руб.`;
                return;
            }

            if (!confirm(`Списать ${totalPrice} руб. за аренду зала?`)) {
                return;
            }

            messageDiv.style.color = '';
            messageDiv.textContent = 'Отправка запроса...';

            try {
                const response = await fetch('rent.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ hallId, startTime, durationHours })
                });

                const result = await response.json();

                if (result.success) {
                    // Списание денег после успешного бронирования
                    const newBalance = currentBalance - totalPrice;
                    localStorage.setItem('userBalance', newBalance);

                    messageDiv.style.color = 'yellow';
                    messageDiv.textContent = `${result.message}`;
                    
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 2500);
                } else {
                    messageDiv.style.color = 'red';
                    messageDiv.textContent = result.message || 'Ошибка при бронировании.';
                }
            } catch (error) {
                console.error(error);
                messageDiv.style.color = 'red';
                messageDiv.textContent = 'Ошибка сети. Попробуйте позже.';
            }
        });

        // Инициализация
        calculateTotalPrice();
    });
</script>


   
    <style>
        
#cursor-follower {
    position: fixed;
    top: 0;
    left: 0;
    width: 50px;           /* подбери под свою картинку */
    height: 50px;
    pointer-events: none;
    z-index: 9999;
    transform: translate(-50%, -50%); /* центрируем картинку */
    opacity: 0;
    transition: opacity 0.3s ease;
}

#cursor-follower img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 0 10px rgba(251, 255, 0, 0.5));
}
    </style>
<!-- Следящая картинка за курсором -->
<div id="cursor-follower">
    <img src="/img/icon-DiplomDemo.png" alt="cursor image">
</div>

<script>
    const follower = document.getElementById('cursor-follower');
    
    let targetX = window.innerWidth / 2;   // начальная позиция по центру
    let targetY = window.innerHeight / 2;
    let currentX = targetX;
    let currentY = targetY;
    let raf;

    function animate() {
        currentX += (targetX - currentX) * 0.05;   // плавность (можно менять)
        currentY += (targetY - currentY) * 0.05;

        follower.style.transform = `translate(${currentX}67px, ${currentY}67px)`;

        raf = requestAnimationFrame(animate);
    }

    // Отслеживаем движение мыши
    document.addEventListener('mousemove', (e) => {
        targetX = e.clientX;
        targetY = e.clientY;
    });

    // Устанавливаем начальную позицию сразу при загрузке
    function initFollower() {
        // Прячем сначала, чтобы не было скачка
        follower.style.opacity = '0';
        follower.style.transition = 'opacity 0.4s ease';
        
        // Запускаем анимацию
        animate();
        
        // Показываем после небольшой задержки
        setTimeout(() => {
            follower.style.opacity = '1';
        }, 300);
    }

    // Запуск после загрузки страницы
    window.addEventListener('load', initFollower);

    // Скрытие при уходе курсора за пределы окна
    document.addEventListener('mouseleave', () => {
        follower.style.opacity = '0';
    });

    document.addEventListener('mouseenter', () => {
        follower.style.opacity = '1';
    });
</script>

</body>
</html>