<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVZ</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Kings&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=PT+Sans+Narrow:wght@400;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Saira:ital,wght@0,100..900;1,100..900&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
<body>

<style>
    /* From Uiverse.io by risabbir */ 
.backfon {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: -1;
  background: radial-gradient(
      ellipse at 20% 30%,
      rgba(73, 226, 43,0.7) 0%,
      rgba(48, 38, 194, 0.5) 50%
    ),
    radial-gradient(
      ellipse at 80% 50%,
      rgba(251, 255, 0, 0.6) 20%,
      rgba(48, 38, 194, 0.5) 70%
    ),
    radial-gradient(
      ellipse at 50% 80%,
      rgba(48, 38, 194, 0.8) 0%,
      rgba(48, 38, 194, 0.5) 65%
    ),
    linear-gradient(135deg, #000000 0%, #0a0520 100%);
  background-blend-mode: overlay, screen, hard-light;
  overflow: hidden;
  animation: aurora-drift 25s infinite alternate ease-in-out;
}

.backfon::before {
  content: "";
  position: absolute;
  width: 200%;
  height: 200%;
  top: -50%;
  left: -50%;
  background: repeating-linear-gradient(
      45deg,
      rgba(255, 255, 255, 0.02) 0px,
      rgba(255, 255, 255, 0.02) 1px,
      transparent 1px,
      transparent 40px
    ),
    repeating-linear-gradient(
      -45deg,
      rgba(255, 255, 255, 0.03) 0px,
      rgba(255, 255, 255, 0.03) 1px,
      transparent 1px,
      transparent 60px
    );
  animation: grid-shift 20s linear infinite;
}

.backfon::after {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  background: radial-gradient(
    circle at center,
    transparent 70%,
    rgba(5, 9, 32, 0.9) 100%
  );
  animation: aurora-pulse 8s infinite alternate;
}


@keyframes grid-shift {
  0% {
    transform: translate(0, 0);
  }
  100% {
    transform: translate(-50%, -50%);
  }
}

@keyframes aurora-pulse {
  0% {
    opacity: 0.8;
    transform: scale(1);
  }
  50% {
    opacity: 0.5;
    transform: scale(1.05);
  }
  100% {
    opacity: 0.8;
    transform: scale(1);
  }

}
  /* Стили для загрузчика */
.loader-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgb(21, 17, 78);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 1;
    transition: opacity 2s ease;
}

.container-loader {
    --size: 300px;
    width: var(--size);
    height: var(--size);
    position: relative;
    zoom: 0.5;
    transform: translateX(-50%);
}

/* Остальные стили для .ball остаются без изменений */


.container-loader .ball {
    position: absolute;
    width: calc(var(--size) + var(--i));
    height: calc(var(--size) + var(--i));
    background-color: var(--color);
    border-radius: 50%;
    animation: move var(--d) linear infinite;
    transform-origin: var(--size);
    mix-blend-mode: hard-light;
    filter: blur(58px);
}

.container-loader .ball:nth-child(even) {
    animation-direction: reverse;
}

@keyframes move {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(359deg);
    }
}

/* Стили для основного контента */
.main-content {
    display: none; /* Скрываем контент пока не загрузится */
}






</style>
    <!-- From Uiverse.io by risabbir --> 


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


    <div class="backfon">

    </div>


   



<header>

    <div class="header-cont1">

        <form action="#">
            <button id="shadow__btn" onclick="openModalRegistration()">
                Регистрация
            </button>
        </form>

    <div class="modal-overlay" id="registrationModal">
    
        <div class="modal-window-registration">

        
            <span class="close-btn" onclick="closeModalRegistration()"><button id="close-modal" class="shadow__btn" style="width: 55px; height: 50px;">X</button></span>
            <h2>Регистрация</h2>                
                
                <div id="adminPanelRegistration" style="display:none; text-align:center; height: 30px;">
                    <h2 style="margin:0px;">Панель управления</h2>
                    <p id="icon-text" style="color:rgb(251, 255, 0);">Добро пожаловать, администратор!</p>
                </div>  


                <div id="userPanelRegistration" style="display:none; text-align:center; height: 30px;"> 
                    <p id="icon-text" style="color:rgb(251, 255, 0);">Добро пожаловать пользователь!</p>
                </div>  

            <!-- HTML форма -->
            <form id="registrationFormUnique">
              

                <div class="login-btn">
                    <input type="text" id="regUsername" placeholder="Логин" required><br>
                    <input type="password" id="regPassword" placeholder="Пароль" required minlength="6">                
                </div>


                <div class="buttons-registration" style="display: flex; justify-content: center;align-items: center; gap: 30px">
                    <button class="shadow__btn" type="submit" style="width: 210px; font-size: 12px;">Принять</button>  
                    <button class="shadow__btn" type="button" style="width: 250px; font-size: 12px;" onclick="handleLogoutRegistration()">Выход из профиля</button> 

                </div>
            </form>


    </div>
</div>



<script>
    function openModalRegistration() {
        document.getElementById('registrationModal').style.display = 'block';
    }

    function closeModalRegistration() {
        document.getElementById('registrationModal').style.display = 'none';
    }

    // Обработчик формы через addEventListener
    document.getElementById('registrationFormUnique').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const username = document.getElementById('regUsername').value;
        const password = document.getElementById('regPassword').value;
        
        try {
            const response = await fetch('/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
            });
            
            const data = await response.json();
            
            if (data.success) {
                handleRegistrationSuccess(data, username);
            } else {
                alert('Ошибка при регистрации: ' + data.message);
            }
        } catch (error) {
            console.error('Ошибка:', error);
        }
    });

    let isAdminRegistration = false;
    let userLoggedInRegistration = false;
    let isUserRegistrasion = false;    
    let currentUserRegistration = '';


    const authUserRegistration = {
        username: '',
        role: ''
    };

    async function handleRegistrationSuccess(data, username) {
        authUserRegistration.username = username;
        authUserRegistration.role = data.role;
        localStorage.setItem('authUserRegistration', JSON.stringify(authUserRegistration));
        
        if (data.role === 'admin') {
            isAdminRegistration = true;
            document.getElementById('adminPanelRegistration').style.display = 'block';



        }
             if(data.role === 'user'){
                isUserRegistrasion = true
                document.getElementById('userPanelRegistration').style.display = 'block';
            }
       
        userLoggedInRegistration = true;
        closeModalRegistration();
        alert('Регистрация успешна!');


   
    }


async function handleLogoutRegistration() {
    const savedUser = localStorage.getItem('authUserRegistration');
    if (!savedUser) {
        alert('Нет авторизованного пользователя');
        return;
    }
    
    const userData = JSON.parse(savedUser);
    
    try {
        // Здесь НЕ нужно отправлять запрос на удаление
        // Просто очищаем данные
        userLoggedInRegistration = false;
        isAdminRegistration = false;
        localStorage.removeItem('authUserRegistration');
        document.getElementById('userPanelRegistration').style.display = 'none';
        document.getElementById('adminPanelRegistration').style.display = 'none';
        alert('Вы вышли из профиля');
    } catch (error) {
        console.error('Ошибка:', error);
    }
}


    // Проверка состояния при загрузке страницы
    window.addEventListener('load', () => {
        const savedUser = localStorage.getItem('authUserRegistration');
        if (savedUser) {
            const userData = JSON.parse(savedUser);
            isAdminRegistration = userData.role === 'admin';
            if (isAdminRegistration) {
                document.getElementById('adminPanelRegistration').style.display = 'block';
            }
            userLoggedInRegistration = true;
        }
    });

    // Дополнительные функции безопасности
    function checkUserStatus() {
        const savedUser = localStorage.getItem('authUserRegistration');
        if (savedUser) {
            const userData = JSON.parse(savedUser);
            if (userData.role === 'admin') {
                document.querySelector('.admin-only').style.display = 'block';
            }
        }
    }

    // Валидация пароля
    function validatePassword(password) {
        const minLength = 6;
        if (password.length < minLength) {
            alert('Пароль должен содержать минимум ' + minLength + ' символов');
            return false;
        }
        return true;
    }

    // Обработка ошибок
    function handleError(error) {
        console.error('Произошла ошибка:', error);
        alert('Произошла ошибка при обработке запроса');
    }

    // Хеширование пароля (простая реализация)
    function hashPassword(password) {
        // В реальном приложении используйте более надежное хеширование
        return btoa(password);
    }
</script>


            <form action="#zal" onclick="slowScrollzal('#zal')"> 
                <button type="submit" id="shadow__btn">
                    Бронь 
                </button>
            </form>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                        <script>function slowScrollzal(id) {
    var offset = 0; // смещение сверху
    $('html, body').animate({
        scrollTop: $(id).offset().top - offset
    }, 1500); // 1000 - время анимации в миллисекундах
    return false;
}
</script>
            
            <form action="rent.php">
                <button type="submit" id="shadow__btn">
                    Арендовать зал 
                </button>
            </form>
        </div>


        <div class="icon-block" style="margin: bottom 20px;">        
            <img id="icon" src="/img/icon-DiplomDemo.png" alt="#" style=" border: 3px solid rgba(48, 38, 194);">
            <p id="icon-text" style="margin-top: 20px; ">AVZ</p>
        </div>



        <div class="header-cont2">
            <form action="#Opis-zal" onclick="slowScroll('#Opis-zal')">
                <button type="submit" id="shadow__btn"> 
                    Описание залов
                </button>
            </form>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


            <script>function slowScroll(id) {
    var offset = 0; // смещение сверху
    $('html, body').animate({
        scrollTop: $(id).offset().top - offset
    }, 1500); // 1000 - время анимации в миллисекундах
    return false;
}
</script>

            
            <form action="#reviews-container" class="variant" onclick="slowScrollreview('#reviews-container')">
                <button type="submit" id="shadow__btn">
                    Отзывы
                </button>
            </form>

                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <script>function slowScrollreview(id) {
    var offset = 0; // смещение сверху
    $('html, body').animate({
        scrollTop: $(id).offset().top - offset
    }, 3000); // 1000 - время анимации в миллисекундах
    return false;
}
</script>                    

            <form action="#footer" class="variant" onclick="slowScrollfooter('#footer')">
                <button type="submit" id="shadow__btn">
                    О нас
                </button>
            </form>

            


            
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


            <script>function slowScrollfooter(id) {
    var offset = 0; // смещение сверху
    $('html, body').animate({
        scrollTop: $(id).offset().top - offset
    }, 3500); // 1000 - время анимации в миллисекундах
    return false;
}
</script>


            
        </div>
    </header>


    <style>

        #H_FirstBlock{
            text-align:center;

            font-size: 50px;


        }

        #P_FirstBlock{
            text-align:center;

            font-size: 20px;

            margin-bottom: 20px;

            color:rgba(251, 255, 0,0.7);

            transition-duration: 0.5s;
        }

        #P_FirstBlock:hover{
            color:rgba(251, 255, 0);
        }

        .first-cont{
            width: 80%;
            height: 800px;
            margin-top: 70px;
            padding:20px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            box-shadow: 0 0 50px black;

            border-radius:20px;
        }

        .left-info{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction:column;

            gap:10px;
            width: 45%;
            height: 80%;

            margin-left: 50px;
/* 
            box-shadow: 0 0 50px black;
            border-radius:20px; */
        }
        
        .container{
            box-shadow: 0 0 50px black;
       
            padding:0px;
            margin-right:50px;

             border-radius: 20px; 

			width: 40%; 


			text-align: center; 
        }

        .balance-section{
            box-shadow: 0 0 50px black;

            border-radius: 5px;
            
            height: 100px;

            padding-top: 20px;
            padding-bottom:20px;

            background-color: rgba(48, 38, 194);

            margin-right:20px;
            margin-left:20px;
        }

        .header-hall{
            background-color: rgba(48, 38, 194);
        
            margin-bottom:30px;

            width: 100%;
            height: 100px;

            border-radius:20px;

            display: flex;
            justify-content: center;
            align-items: center;

            
        }

         #hall-selection{
            background-color: rgba(48, 38, 194, 1);
            padding: 15px; 
            margin-bottom: 20px; 
            margin-right:20px;
            margin-left:20px;            
            border-radius: 8px; 
            cursor: pointer; 
            transition: background-color 0.3s ease, transform 0.2s ease;


         }
    </style>


<div class="first-cont">

<div class="left-info">


        <h1 id="H_FirstBlock">Aренда волейбольных<br> залов Калининград</h1>

        <p id="P_FirstBlock">Занимайся спортом вместе с ARZ!</p>        


    
        <img src="/img/photo-collage.png (1).png" alt="#" style="width: 600px; height:600px;border-radius:10px;">
    
</div>

<!-- А спрва будет контейнер -->
       
<div class="container">
    
    <div class="header-hall">
        <h2 style="margin:0px;">Ознакомьтесь с нашими залами</h2>        
    </div>
    

    <div class="balance-section">
        <span style="font-size:20px;" id="user-balance-display">Ваш баланс: 0.00 руб.</span>
        <button class="recharge-button" id="shadow__btn" onclick="window.location.href='cash.html'">Пополнить счет</button>
    </div>

    <div id="hall-selection" >
        <!-- Список залов будет загружен сюда -->
        <p>Загрузка залов...</p>
    </div>

    <div class="hall-info" id="hall-info" style="display: none; color: #fbff00;">
        <!-- Информация о выбранном зале -->
        <h3 id="selected-hall-name"></h3>
        <p><strong>Цена за час:</strong> <span id="hall-price"></span> руб.</p>
        <p><strong>Требуется игроков:</strong> <span id="hall-players"></span></p>
        <p><strong>Общая стоимость аренды:</strong> <span id="hall-total-price"></span> руб.</p><br>
        
        <div class="" style="width:100%;     display: flex;
    justify-content: space-between;
    align-items: center;">        
        <!-- Кнопка аренды -->
            <button class="shadow__btn" id="rent-btn" onclick="goToRentPage()" style="width: 270px; height: 50px; font-size:16px;">Арендовать зал</button>
            <!-- КНОПКА ЗАКРЫТИЯ -->
            <button class="shadow__btn" onclick="closeHallInfo()" style="width: 270px; height: 50px;">Закрыть</button>
        </div>

    </div>

</div>

    <!-- Начало zal -->
</div>

    <!-- Начало верстки блока zal -->
    <style>
    #zal{
    width: 80%;
    height: 800px;

    margin-top: 50px;
    border-radius: 20px;



    box-shadow: 0 0 50px black;


display: flex;
flex-direction:column;
justify-content: space-between;
align-items: center;

}

.header-zal-cont{
    width: 100%;
    height: 30%;


    border-radius: 20px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    background-color: rgba(48, 38, 194);

}

.counter-container{
    text-align: center;
    margin-right: 50px;

    width: 300px;
    height: 150px;

    font-size: 12px;

    background-color: rgba(48, 38, 194);
    box-shadow: 0 0 20px rgba(251, 255, 0);


    border-radius: 20px;
    
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;

    margin-left: 50px;
}

h1{
    color: rgba(251, 255, 0,0.7);
    transition-duration: 0.3s;
}

h1:hover{
    color: rgba(251, 255, 0);
}

#nowTime{
    color: rgba(251, 255, 0,0.8);
    transition-duration: 0.3s;
}

#nowTime:hover{
    color: rgba(251, 255, 0);

}

#counter{
    color: rgba(251, 255, 0,0.8);
    transition-duration: 0.3s;
}

#counter:hover{
    color: rgba(251, 255, 0);
}




.clock-container{
    text-align: center;
    margin-right: 50px;

    width: 300px;
    height: 150px;

    font-size: 12px;

    background-color: rgba(48, 38, 194);
    color: rgba(251, 255, 0,0.8);
    box-shadow: 0 0 20px rgba(251, 255, 0);

    border-radius: 20px;
    
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

#clock{
    font-size: 20px;


    transition-duration: 0.3s;
}

#clock:hover{
    color: rgba(251, 255, 0);

}

.zal-cont{
    width: 100%;
    height: 80%;


    border-radius: 20px;

    display: flex;
    justify-content: center;
    align-items: center;
}
    </style>


    <div id="zal">

        <div class="header-zal-cont">


            <div class="counter-container">

                <h1 style="font-size: 20px;" id="nowTime">Счетчик посетителей:</h1>
                <div id="counter" style="font-size: 20px;">0</div>
            
            </div>

            <script>
                // Получаем сохраненное значение из localStorage
                let currentVisitors = parseInt(localStorage.getItem('visitorsCount')) || 0;
                const maxVisitors = 3167; // Максимальное количество посетителей
                const minVisitors = 444;    // Минимальное количество посетителей
                
                // Функция для изменения счетчика
                function updateCounter() {
                    // Случайным образом определяем действие
                    const action = Math.random() > 0.5 ? 'add' : 'remove';
                    
                    if (action === 'add' && currentVisitors < maxVisitors) {
                        currentVisitors++;
                    } else if (action === 'remove' && currentVisitors > minVisitors) {
                        currentVisitors--;
                    }
                    
                    // Обновляем отображение счетчика
                    document.getElementById('counter').innerText = currentVisitors;
                    
                    // Сохраняем значение в localStorage
                    localStorage.setItem('visitorsCount', currentVisitors);
                }

                // Запускаем обновление каждые 2 секунды
                setInterval(updateCounter, 2000);

                // Начальное обновление
                updateCounter();
            </script>



            <h1 style="text-align: center; ">Текущие<br> бронирования</h1>



        



            <div class="clock-container">
                <h1 id="nowTime">Текущее время:</h1>
                <div id="clock">00:00:00</div>
            </div>

            <script>
                // Функция для форматирования чисел
                function formatTime(time) {
                    return time < 10 ? '0' + time : time;
                }

                // Функция обновления времени
                function updateClock() {
                    const now = new Date();
                    
                    const hours = formatTime(now.getHours());
                    const minutes = formatTime(now.getMinutes());
                    const seconds = formatTime(now.getSeconds());
                    
                    document.getElementById('clock').innerText = `${hours}:${minutes}:${seconds}`;
                }

                // Обновляем время каждую секунду
                setInterval(updateClock, 1000);

                // Начальный вызов
                updateClock();
            </script>





        </div>


<style>
    /* Минимальные стили для структуры */

/* Добавляем отступ сверху, чтобы не прилипать к шапке */ 
        h1 {  }
        
        

       
        .hall-option, .booking-item,.user-balance-display{ background-color:       rgba(48, 38, 194, 1); padding: 15px; margin-bottom: 15px; border-radius: 8px; cursor: pointer; transition: background-color 0.3s ease, transform 0.2s ease;}
        .hall-option:hover, .booking-item:hover {     background: rgba(255, 255, 255, 0.12);
    border:  #fbff00 ; transform: translateY(-3px); box-shadow: 0 0px 50px black;}
        .hall-option p, .booking-item p { margin: 5px 0; color: #fbff00;}
        .hall-option strong, .booking-item strong,strong,span,#text { color: #fbff00; }
        .hall-info { background-color: rgba(0,0,0,0.4); padding: 20px; border-radius: 8px; margin-top: 20px; border: 1px solid rgba(255,255,255,0.2); }
        .no-bookings { color: #aaa; font-style: italic;}
        .booking-actions button {background-color: rgba(48, 38, 194, 1); margin-top: 10px; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.9em; margin-left: 5px; transition: background-color 0.3s ease transform 0.2s ease;}
        .booking-actions button:hover{background-color: rgba(48, 38, 194, 1)}
        .join-button { background-color: #007bff; }
        .join-button:hover { background-color: #0056b3; }
        .delete-button { background-color: #dc3545; }
        .delete-button:hover { background-color: #c82333; }



        .bookings-first-cont{
            display: flex;
            justify-content: center;
            align-items: center;

            width: 100%;
            height: 100%;
        }

        #bookings-container{
            width: 80%;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .booking-item{
            
    background: rgba(48, 38, 194);
    border-radius: 18px;
    padding: 25px;
    transition: all 0.3s ease;
    box-shadow: 0 0 50px black;
    border:2px solid black,0.6;



        }
.booking:hover {
    transform: translateY(-8px);
    
    border-color:2px solid rgba(251, 255, 0,1);

}
    </style>


            <div class="bookings-first-cont">
                <div id="bookings-container" >
                    <!-- Список бронирований будет загружен сюда -->
                    <p class="no-bookings">Загрузка бронирований...</p>
                </div>                   
            </div>

    <script>
    const API_URL = 'get_data.php';

    // ==================== ГЛОБАЛЬНЫЕ ПЕРЕМЕННЫЕ ====================
    let hallsData = [];
    let bookingsData = [];
    let currentBalance = 0;

    // ==================== ЗАГРУЗКА ДАННЫХ ====================
    document.addEventListener('DOMContentLoaded', () => {
        fetchInitialData();
        loadBalance();
        updateClock();
    });

    function fetchInitialData() {
        fetch(API_URL)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                hallsData = data.halls || [];
                bookingsData = data.bookings || [];   // ← важно для глобальной переменной
                
                displayHalls(hallsData);
                displayBookings(bookingsData);
            })
            .catch(error => {
                console.error('Ошибка загрузки данных:', error);
                document.getElementById('hall-selection').innerHTML = '<p>Не удалось загрузить данные залов.</p>';
                document.getElementById('bookings-container').innerHTML = '<p class="no-bookings">Не удалось загрузить бронирования.</p>';
            });
    }

    // ==================== ОТОБРАЖЕНИЕ ЗАЛОВ (оставляем как было) ====================
    function displayHalls(halls) {
        const hallSelectionDiv = document.getElementById('hall-selection');
        hallSelectionDiv.innerHTML = '';
        if (halls.length === 0) {
            hallSelectionDiv.innerHTML = '<p>Нет доступных залов.</p>';
            return;
        }
        halls.forEach(hall => {
            const div = document.createElement('div');
            div.className = 'hall-option';
            div.innerHTML = `
                <p><strong>${hall.name}</strong> - ${hall.pricePerHour} руб./час</p>
            `;
            div.onclick = () => displayHallInfo(hall.id);
            hallSelectionDiv.appendChild(div);
        });
    }

    function displayHallInfo(hallId) {
        const selectedHall = hallsData.find(hall => hall.id === hallId);
        const hallInfoDiv = document.getElementById('hall-info');
        if (selectedHall) {
            hallInfoDiv.style.display = 'block';
            document.getElementById('selected-hall-name').textContent = selectedHall.name;
            document.getElementById('hall-price').textContent = selectedHall.pricePerHour;
            document.getElementById('hall-players').textContent = selectedHall.requiredPlayers || 'Не указано';
            
            const exampleDuration = 1;
            const totalPrice = selectedHall.pricePerHour * exampleDuration;
            document.getElementById('hall-total-price').textContent = totalPrice;
            
            localStorage.setItem('selectedHallId', hallId);
        } else {
            hallInfoDiv.style.display = 'none';
        }
    }

    function goToRentPage() {
        const selectedHallId = localStorage.getItem('selectedHallId');
        if (selectedHallId) {
            window.location.href = `rent.php?hallId=${selectedHallId}`;
        } else {
            alert('Пожалуйста, сначала выберите зал.');
        }
    }

    function closeHallInfo() {
        const hallInfoDiv = document.getElementById('hall-info');
        if (hallInfoDiv) hallInfoDiv.style.display = 'none';
    }

    // ==================== ОТОБРАЖЕНИЕ БРОНИРОВАНИЙ ====================
    function displayBookings(bookings) {
        const bookingsContainer = document.getElementById('bookings-container');
        bookingsContainer.innerHTML = '';

        if (bookings.length === 0) {
            bookingsContainer.innerHTML = '<p class="no-bookings">У вас пока нет активных бронирований.</p>';
            return;
        }

        bookings.forEach(booking => {
            const hall = hallsData.find(h => h.id === booking.hallId);
            const hallName = hall ? hall.name : 'Неизвестный зал';
            
            const startTime = new Date(booking.startTime).toLocaleString('ru-RU');
            const endTime = new Date(booking.endTime).toLocaleString('ru-RU');
            const pricePerPerson = Math.round(booking.totalPrice / 12);

            const bookingDiv = document.createElement('div');
            bookingDiv.className = 'booking-item';
            
            bookingDiv.innerHTML = `
                <p><strong>Зал:</strong> ${hallName}</p><br><br>
                <p><strong>Время:</strong> с ${startTime}<br><br> по ${endTime}</p>
                <p><strong>Длительность:</strong> ${booking.durationHours} часа(ов)</p><br><br>
                <p><strong>Общая стоимость:</strong> ${booking.totalPrice} руб.</p><br><br>
                <p><strong>Цена за одного человека:</strong> ${pricePerPerson} руб.</p><br><br>
                <div class="booking-actions">
                    <button class="join-button" id="shadow__btn" onclick="joinBooking('${booking.id}')">Вступить в зал</button>
                    <button class="delete-button" id="shadow__btn" onclick="cancelBooking('${booking.id}')">Не интересно</button>
                </div>
            `;
            bookingsContainer.appendChild(bookingDiv);
        });
    }

    // ==================== ДЕЙСТВИЯ С БРОНИРОВАНИЯМИ ====================
    function joinBooking(bookingId) {
        const bookingIndex = bookingsData.findIndex(b => b.id === bookingId);
        if (bookingIndex === -1) {
            alert("Ошибка: бронирование не найдено.");
            return;
        }

        const booking = bookingsData[bookingIndex];
        const pricePerPerson = Math.round(booking.totalPrice / 12);

        if (currentBalance < pricePerPerson) {
            alert(`Недостаточно средств!\nНужно: ${pricePerPerson} руб.\nВаш баланс: ${currentBalance.toFixed(0)} руб.`);
            return;
        }

        if (!confirm(`Списать ${pricePerPerson} руб. и вступить в зал?`)) return;

        currentBalance -= pricePerPerson;
        localStorage.setItem('userBalance', currentBalance);
        updateBalanceDisplay();

        bookingsData.splice(bookingIndex, 1);
        saveBookingsToServer();
        displayBookings(bookingsData);

        alert(`✅ Вы успешно вступили в зал! Списано ${pricePerPerson} руб.`);
    }

    function cancelBooking(bookingId) {
        if (!confirm('Вы уверены, что хотите убрать это бронирование?')) return;

        const bookingIndex = bookingsData.findIndex(b => b.id === bookingId);
        if (bookingIndex === -1) {
            alert("Ошибка: бронирование не найдено.");
            return;
        }

        bookingsData.splice(bookingIndex, 1);
        saveBookingsToServer();
        displayBookings(bookingsData);

        alert("Зал успешно удалён.");
    }

    // ==================== СОХРАНЕНИЕ ====================
    function saveBookingsToServer() {
        fetch('save_bookings.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(bookingsData)
        }).catch(err => console.error('Ошибка сохранения:', err));
    }

    // ==================== БАЛАНС ====================
    function loadBalance() {
        currentBalance = parseFloat(localStorage.getItem('userBalance')) || 0;
        updateBalanceDisplay();
    }

    function updateBalanceDisplay() {
        const el = document.getElementById('user-balance-display');
        if (el) el.textContent = `Ваш баланс: ${currentBalance.toFixed(0)} руб.`;
    }
    </script>



</div>


     



    <!-- Конец zal -->

    <!-- Начало Opis-zal -->

    <style>
    #Opis-zal{
    width: 80%;
    height: 2000px;

    margin-top: 50px;
    border-radius: 20px;
    border: green;

    box-shadow: 0 0 50px black;


    display: flex;

    flex-direction: column;

    }

    h2{

    color: rgba(251, 255, 0,0.8);
    transition-duration: 0.3s;

    margin-top: 20px;
    margin-bottom: 20px;
    }

    h2:hover{
        color: rgba(251, 255, 0);
    }


    .header-Opis-zal{
    width: 100%;
    height: 100px;

    margin-bottom: 50px;

    border-radius: 20px;
    box-shadow: 0 0 50px black;
    display: flex;

    justify-content: center;
    align-items: center;

        background-color: rgba(48, 38, 194);


    
    }

    .Opis-zal-cont1{


        display: flex;
        justify-content: space-between;
        align-items: center;
    

        margin-left: 100px;
        margin-right: 100px;



        text-align: center;

    }

    .Opis-zal-cont2{


        display: flex;
        justify-content: space-between;
        align-items: center;


        margin-left: 100px;
        margin-right: 100px;

        text-align: center;
    }

    .cont-Opis{
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        
        width: 500px;

        margin-bottom: 50px;


        border-radius: 20px;


        box-shadow: 0 0 50px black;
        transition-duration: 0.5s;
    }



    .adres{
        width: 80%;
        height: 300px;  

        box-shadow: 0 0 50px black;
        background-color: rgba(48, 38, 194);
        border-radius: 20px;

        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-direction: column;
        padding:20px;

        margin-bottom: 20px;    


    }


    #adres-text{
        color: rgb(251, 255, 0,0.8);
        transition-duration: 0.5s;

        font-size: 18px;

        width: 100%;


        text-align: center;



    }

    #adres-text:hover{
        color: rgba(251, 255, 0);
    }


    #toggle-btn{
        margin-top: 20px;
    
    background-color: rgba(251, 255, 0,0.7);
    color: rgba(48, 38, 194,0.9);
    border: 2px solid rgba(251, 255, 0, 0.3);

      padding: 10px 20px;
  border: 2px solid rgba(251, 255, 0);

  font-size: 17px;
  border-radius: 5px;
        
}
   #toggle-btn:hover {
  box-shadow: 0 0 5px rgba(251, 255, 0, 0.6),
              0 0 25px rgba(251, 255, 0),
              0 0 5px rgba(48, 38, 194);


    background-color: rgba(251, 255, 0);
    color: rgba(48, 38, 194);
    border: 2px solid rgba(251, 255, 0);
}

    .toggleBtn{
        margin-top: 20px;
    
    background-color: rgba(251, 255, 0,0.7);
    color: rgba(48, 38, 194,0.9);
    border: 2px solid rgba(251, 255, 0, 0.3);

      padding: 10px 20px;
  border: 2px solid rgba(251, 255, 0);

  font-size: 17px;
  border-radius: 5px;
        
}
   .toggleBtn:hover {
  box-shadow: 0 0 5px rgba(251, 255, 0, 0.6),
              0 0 25px rgba(251, 255, 0),
              0 0 5px rgba(48, 38, 194);


    background-color: rgba(251, 255, 0);
    color: rgba(48, 38, 194);
    border: 2px solid rgba(251, 255, 0);
}


    </style>



    <div id="Opis-zal">
        <div class="header-Opis-zal">
            <h1>
                Описание залов
            </h1>

        </div>

        <div class="Opis-zal-cont1">

            <div class="cont-Opis">
                <h2>
                    Динамо
                </h2>

                <div class="adres">
                    <p id="adres-text" style="margin-bottom: 20px;">ул. Профессора Баранова, 36</p>

                    <p id="icon-text" style="font-size: 15px;">
                        Данный зал отлично подойдет для тех,<br> 
                        кому будет удобно приезжать к центру города.<br><br>
                        Благоприятный паркет.
                    </p>

                <div class="yandex">
                    <form action="#">
                        <button id="shadow__btn" class="toggleBtn" onclick="Dinamo()" style="margin-top: 20px; margin-bottom: 20px; width: 250px; height: 50px; font-size: 12px;">
                            <span style="font-weight: 600;">Построить маршрут</span>
                        </button>
                    </form>
                </div>

                    <script>

                        function Dinamo() {
                            window.open("https://yandex.ru/maps/?rtext=~54.720803, 20.504729", "_blank");
                                            }

                    </script>                    
                </div>



                                      
    <div class="video-container">
        <!-- Контейнер для видеоплеера -->
        <video 
            id="Dinamo" 
            controls 
            preload="auto"
            width="640"
            height="360"
            poster="/img/dinamo-imageVideo01.png">
            <!-- Укажите пути к вашим видеофайлам -->
            <source src="/video/zal-dinamo.mp4" type="video/mp4">
            <source src="/video/zal-dinamo.mp4" type="video/webm">
            Ваш браузер не поддерживает HTML5 видео
        </video>


        
        <button id="toggle-btn" class="shadow__btn" data-video="Dinamo">
            Свернуть видео
        </button>
    </div>

    <script>
        // Функция для обработки PiP
        function togglePiP(videoElement) {
            try {
                if (document.pictureInPictureElement === videoElement) {
                    await.document.exitPictureInPicture();
                } else {
                    await.videoElement.requestPictureInPicture();
                }
            } catch (error) {
                console.error('Ошибка PiP:', error);
            }
        }

        // Обработчик для всех кнопок
        document.querySelectorAll('#toggle-btn').forEach(button => {
            const videoId = button.dataset.video;
            const video = document.querySelector(`#${videoId}`);

            button.addEventListener('click', async () => {
                try {
                    if (document.pictureInPictureElement === video) {
                        await document.exitPictureInPicture();
                        button.textContent = 'Свернуть видео';
                    } else {
                        await video.requestPictureInPicture();
                        button.textContent = 'Отключить видео';
                    }
                } catch (error) {
                    console.error('Ошибка PiP:', error);
                }
            });

            // Добавляем обработчики событий для видео
            video.addEventListener('enterpictureinpicture', () => {
                button.textContent = 'Отключить видео';
            });

            video.addEventListener('leavepictureinpicture', () => {
                button.textContent = 'Свернуть видео';
            });
        });
    </script>
    </div>



    <style>
        .video-container {
            max-width: 800px;

            padding: 20px;
            border: 20px;
            box-shadow: 0 0 50px black;
            

            border-radius: 20px;
        }
        
        .video-container video {
            max-width: 460px;
            max-height: 258px;
            border-radius: 8px;

            box-shadow: 0 0 30px black;
        }
        
        .pip-button {
            margin-top: 15px;
            padding: 10px 20px;
            background: #469396;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;

            transition-duration: 0.3s;
        }
        
        .pip-button:hover {
            background: #5bc2c5;
   
        }

        
    </style>

            <div class="cont-Opis">
                <h2>
                    Трудовые резервы
                </h2>
                <div class="adres">
                    <p id="adres-text" style="margin-bottom: 20px;">ул. Горького, 83</p>

                    <p id="icon-text" style="font-size: 15px;">                      
                        Данный зал отлично подойдет для тех,<br> 
                        кому будет удобно приезжать из "Сельмы".<br><br>
                        Паркет не только для волейбольной обуви.<br>
                        Сетку можно регулировать под удобную для вас высоту.
                    </p>

                <div class="yandex">
                    <form action="#">
                        <button id="shadow__btn" onclick="Resrvi()" style="margin-top: 20px; margin-bottom: 20px; width: 250px; height: 50px; font-size: 12px;">
                            <span style="font-weight: 600;">Построить маршрут</span>
                        </button>
                    </form>
                </div>

                    <script>

                        function Resrvi() {
                            window.open("https://yandex.ru/maps/?rtext=~54.730630, 20.507801", "_blank");
                                            }

                    </script>                    
                </div>




                                      
    <div class="video-container"> 
        <!-- Контейнер для видеоплеера -->
        <video 
            id="reservi-zal" 
            controls 
            preload="auto"
            width="640"
            height="360"
            poster="/img/trudovie-imageVideo.png" style="height: 345px;">
            <!-- Укажите пути к вашим видеофайлам -->
            <source src="/video/reservi-zal.mp4" type="video/mp4">
            <source src="/video/reservi-zal.mp4" type="video/webm">
            Ваш браузер не поддерживает HTML5 видео
        </video>


        
        <button id="toggle-btn" class="shadow__btn" data-video="reservi-zal">
            Свернуть видео
        </button>
    </div>

    <script>
        // Функция для обработки PiP
        function togglePiP(videoElement) {
            try {
                if (document.pictureInPictureElement === videoElement) {
                    await.document.exitPictureInPicture();
                } else {
                    await.videoElement.requestPictureInPicture();
                }
            } catch (error) {
                console.error('Ошибка PiP:', error);
            }
        }

        // Обработчик для всех кнопок
        document.querySelectorAll('#toggle-btn').forEach(button => {
            const videoId = button.dataset.video;
            const video = document.querySelector(`#${videoId}`);

            button.addEventListener('click', async () => {
                try {
                    if (document.pictureInPictureElement === video) {
                        await document.exitPictureInPicture();
                        button.textContent = 'Свернуть видео';
                    } else {
                        await video.requestPictureInPicture();
                        button.textContent = 'Отключить видео';
                    }
                } catch (error) {
                    console.error('Ошибка PiP:', error);
                }
            });

            // Добавляем обработчики событий для видео
            video.addEventListener('enterpictureinpicture', () => {
                button.textContent = 'Отключить видео';
            });

            video.addEventListener('leavepictureinpicture', () => {
                button.textContent = 'Свернуть видео';
            });
        });
    </script>                    
            </div>

        </div>
        
        <div class="Opis-zal-cont2">
            <div class="cont-Opis">
                <h2>
                    Автотор
                </h2>
                <div class="adres">
                    <p id="adres-text" style="margin-bottom: 20px; ">Микрорайон Александра Космодемьянского <br> ул. Тихоокеанская, 5.</p>
                    
                    <p id="icon-text" style="font-size: 15px;">
                        Данный зал отлично подойдет для тех,<br> 
                        кому будет удобно выезжать за пределы города.<br><br>
                        Паркет только для волейбольный обуви.<br>
                        Великолепно подходит для любителей высоких потолков и большого пространства.
                    </p>

                <div class="yandex">
                    <form action="#">
                        <button id="shadow__btn" onclick="Avtotor()" style="margin-top: 20px; margin-bottom: 20px; width: 250px; height: 50px; font-size: 12px;">
                            <span style="font-weight: 600;">Построить маршрут</span>
                        </button>
                    </form>
                </div>

                    <script>

                        function Avtotor() {
                            window.open("https://yandex.ru/maps/?rtext=~54.720657, 20.351297", "_blank");
                                            }

                    </script>                    
                </div>





    <div class="video-container">
        <!-- Контейнер для видеоплеера -->
        <video 
            id="Avtotor" 
            controls 
            preload="auto"
            width="640"
            max-height="250"
            poster="/img/avtotot-imageVideo0.png">
            <!-- Укажите пути к вашим видеофайлам -->
            <source src="/video/dinamo-zal1.mp4" type="video/mp4">
            <source src="/video/dinamo-zal1.mp4" type="video/webm">
            Ваш браузер не поддерживает HTML5 видео
        </video>


        
        <button id="toggle-btn" class="shadow__btn" data-video="Avtotor">
            Свернуть видео
        </button>
    </div>

    <script>
        // Функция для обработки PiP
        function togglePiP(videoElement) {
            try {
                if (document.pictureInPictureElement === videoElement) {
                    await.document.exitPictureInPicture();
                } else {
                    await.videoElement.requestPictureInPicture();
                }
            } catch (error) {
                console.error('Ошибка PiP:', error);
            }
        }

        // Обработчик для всех кнопок
        document.querySelectorAll('#toggle-btn').forEach(button => {
            const videoId = button.dataset.video;
            const video = document.querySelector(`#${videoId}`);

            button.addEventListener('click', async () => {
                try {
                    if (document.pictureInPictureElement === video) {
                        await document.exitPictureInPicture();
                        button.textContent = 'Свернуть видео';
                    } else {
                        await video.requestPictureInPicture();
                        button.textContent = 'Отключить видео';
                    }
                } catch (error) {
                    console.error('Ошибка PiP:', error);
                }
            });

            // Добавляем обработчики событий для видео
            video.addEventListener('enterpictureinpicture', () => {
                button.textContent = 'Выключить видео';
            });

            video.addEventListener('leavepictureinpicture', () => {
                button.textContent = 'Свернуть видео';
            });
        });
    </script>

                    
            </div>

            <div class="cont-Opis">
                <h2>
                    Яблочная
                </h2>
                <div class="adres">
                    <p id="adres-text" style="margin-bottom: 20px; margin-top: 25px;">Яблочная ул., 3А, корп. 1</p>      
                    
                    <p id="icon-text" style="font-size: 15px;">                      
                        Данный зал отлично подойдет для тех,<br> 
                        кто будет добираться из "Балтрайона".<br><br>
                        Паркет не только для волейбольной обуви.<br>
                        Отлично подходит для тренировок среднего уровня.
                    </p>

                <div class="yandex">
                    <form action="#">
                        <button id="shadow__btn" onclick="Jablochnaya()" style="margin-top: 20px; margin-bottom: 20px; width: 250px; height: 50px; font-size: 12px">

                            <span style="font-weight: 600;">Построить маршрут</span>
                        </button>
                    </form>
                </div>

                    <script>

                        function Jablochnaya() {
                            window.open("https://yandex.ru/maps/?rtext=~54.689934, 20.534598", "_blank");
                                            }

                    </script>

                </div>





                    
    <div class="video-container" id="backfon">
        <!-- Контейнер для видеоплеера -->
        <video 
            id="Jablochnaya" 
            controls 
            preload="auto"
            width="640"
            height="250"
            poster="/img/jablochnaja-imageVideo1.png" style="height: 345px;">
            <!-- Укажите пути к вашим видеофайлам -->
            <source src="/video/jablochnaya-zal1.mp4" type="video/mp4">
            <source src="/video/jablochnaya-zal1.mp4" type="video/webm">
            Ваш браузер не поддерживает HTML5 видео
        </video>


        
        <button id="toggle-btn" class="shadow__btn" data-video="Jablochnaya">
            Свернуть видео
        </button>
    </div>

    <script>
        // Функция для обработки PiP
        function togglePiP(videoElement) {
            try {
                if (document.pictureInPictureElement === videoElement) {
                    await.document.exitPictureInPicture();
                } else {
                    await.videoElement.requestPictureInPicture();
                }
            } catch (error) {
                console.error('Ошибка PiP:', error);
            }
        }

        // Обработчик для всех кнопок
        document.querySelectorAll('#toggle-btn').forEach(button => {
            const videoId = button.dataset.video;
            const video = document.querySelector(`#${videoId}`);

            button.addEventListener('click', async () => {
                try {
                    if (document.pictureInPictureElement === video) {
                        await document.exitPictureInPicture();
                        button.textContent = 'Свернуть видео';
                    } else {
                        await video.requestPictureInPicture();
                        button.textContent = 'Отключить видео';
                    }
                } catch (error) {
                    console.error('Ошибка PiP:', error);
                }
            });

            // Добавляем обработчики событий для видео
            video.addEventListener('enterpictureinpicture', () => {
                button.textContent = 'Отключить видео';
            });

            video.addEventListener('leavepictureinpicture', () => {
                button.textContent = 'Свернуть видео';
            });
        });
    </script>
            </div>
        </div>

    </div>

    <!-- Конец Opis-zal -->



    <!-- ====================== НАЧАЛО БЛОКА "ПОЧЕМУ НУЖНО ВЫБРАТЬ НАС" ====================== -->

<!-- ==================== ПОЧЕМУ ВЫБРАТЬ НАС ==================== -->


<style>

.why-us {
    
    color: white;
    text-align: center;

    box-shadow: 0 0 50px black;

    margin-top:50px;
    margin-bottom: 50px;

    width: 80%;

    border-radius:20px;

    
}

.container-why-us{
padding-bottom:50px;

width: 100%;

}
.section-title {
    font-size: 2.8rem;
    margin-bottom: 60px;
    color: white;
}

.why-us-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.why-card {
    background: rgb(48, 38, 194);
    padding: 40px 25px;
    border-radius: 20px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.why-card:hover {
    transform: translateY(-10px);
    background: rgba(255, 255, 255, 0.12);
    border-color: #fbff00;
}

.icon-circle {
    width: 90px;
    height: 90px;
    margin: 0 auto 25px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 42px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
}

.why-card h3 {
    font-size: 1.6rem;
    margin: 15px 0 20px;
    color: #fbff00;
}

.why-card p {
    font-size: 1.1rem;
    line-height: 1.6;
    opacity: 0.95;
}

/* Адаптивность */
@media (max-width: 768px) {
    .section-title {
        font-size: 2.2rem;
    }
}
</style>


<section class="why-us">
    <div class="container-why-us">
        <h2 class="section-title">Почему вы должны выбрать <span style="color:#fbff00;">НАС</span></h2>
        
        <div class="why-us-grid">
            
            <!-- Блок 1 -->
            <div class="why-card">
                <div class="icon-circle" style="background:#fbff00;">
                    <span>📍</span>
                </div>
                <h3>Актуальность сайта</h3>
                <p id="icon-text">Мы постоянно обновляем информацию о свободных залах в реальном времени. Никогда не упустите нужный зал из-за устаревших данных.</p>
            </div>

            <!-- Блок 2 -->
            <div class="why-card">
                <div class="icon-circle" style="background:#fbff00; color:#fbff00;">
                    <span>🌆</span>
                </div>
                <h3>Все залы Калининграда</h3>
                <p id="icon-text">Самая полная база залов в городе. От маленьких уютных залов до больших профессиональных залов с требунами и судейской стойкой — у нас есть всё.</p>
            </div>

            <!-- Блок 3 -->
            <div class="why-card">
                <div class="icon-circle" style="background:#fbff00;">
                    <span>⚡</span>
                </div>
                <h3>Удобный интерфейс</h3>
                <p id="icon-text">Простое и интуитивно понятное бронирование за несколько кликов. Удобный календарь, расчёт стоимости и мгновенное подтверждение.</p>
            </div>

        </div>
    </div>
</section>

<!-- ====================== КОНЕЦ БЛОКА "ПОЧЕМУ НУЖНО ВЫБРАТЬ НАС" ====================== -->





    <!-- Начало блока "Отзывы" -->
    
<!-- ====================== БЛОК ОТЗЫВОВ ====================== -->
<style>




    #review-form {


        border-radius: 16px;
        margin-bottom: 40px;
        box-shadow: 0 0 50px black;

        width: 600px;
        height: 800px;

        border-radius:20px;

        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-direction:column;
        
    }


    #review-form h2 {
        width: 100%;
        height: 100px;

        display: flex;
        justify-content: center;
        align-items: center;

        text-align: center;
        color: #fbff00,0.7;
        margin: 0px;
        font-size: 30px;

        background-color: rgba(48, 38, 194, 1);
        border-radius: 20px;

        transition:0.5s;
    }

    #review-form h2:hover{
        color: #fbff00;
    }


    ##review-form h2:hover{
        color:#fbff00;
    }

    .form-main{
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-direction: column;

        width: 100%;
        height: 500px;
    }

     textarea {
        margin-top: 50px;
        
        width: 400px;
        height: 120px;
    }



    label {
        display: block;

        color: #fbff00b7;
        font-size: 0.95rem;

        margin-bottom: 20px;

        transition:0.5s;
    }

    label:hover{
        color: #fbff00;
    }

    .file-input {
        width: 450px;
        height: 50px;

        gap: 20px;


        border-radius: 10px;

        font-size: 0.95rem;
    }

    .name-input{
        width: 300px;
        height: 80px;
    }

/* ==================== КАРТОЧКИ ОТЗЫВОВ ==================== */
    .reviews-list {
        display:flex;
        justify-content: space-between;
        align-items: flex-start;

        gap:30px;

    }

    .review {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 20px;
        border: 1px solid rgba(251, 255, 0, 0.15);
        transition: all 0.4s ease;
        overflow: hidden;

        width: 300px;
        height: 500px;

        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-direction:column;
    }

    .review:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 35px rgba(0, 0, 0, 0.4);
        border-color: #fbff00;
        background: rgba(255, 255, 255, 0.12);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(251, 255, 0, 0.2);

        gap: 100px;
    }

    .review-author {
        font-weight: bold;
        color: #fbff00;
        font-size: 1.1rem;
    }

    .review-date {
        font-size: 0.9rem;
        opacity: 0.75;
    }

    .review img {
        max-width: 200px;
        max-height:200px;
        border-radius: 10px;
        margin: 12px 0 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    p{
        color: #fbff00;
    }



    

</style>

<div id="reviews-container">
    <!-- Форма отправки -->
    <div id="review-form" class="review-form">
        <h2>Оставить отзыв</h2>
        
        <form id="reviewForm" enctype="multipart/form-data">
            <div class="form-main">

                        <input class="name-input" id="shadow__btn" type="text" name="name" placeholder="Ваше имя" required>
           
                        <div class="" style="        display: flex;
                                                    justify-content: space-between;
                                                    align-items: center;
                                                    flex-direction: column;">
                            <label>Прикрепить фото:</label>
                            <input id="shadow__btn" type="file" name="photo" accept="image/*" class="file-input">                            
                        </div>

          
         



                    <textarea id="shadow__btn" name="text" rows="3" placeholder="Напишите ваш отзыв..." required></textarea>
      
            </div>

            <button type="submit" class="shadow__btn review-submit-btn" style="margin-left:80px; margin-top:30px; margin-bottom:30px;">Опубликовать отзыв</button>
            
            <div id="message" style="margin-bottom:30px; color: #fbff00;"></div>
        </form>
        
    </div>

    <!-- Список отзывов -->
    <div class="reviews-list" id="reviewsList">
        <p class="loading-message">Загрузка отзывов...</p>
    </div>
</div>
<script>
// --- Функции для работы с отзывами ---

// Функция для форматирования даты
function formatDateTime(isoString) {
    if (!isoString) return '';
    try {
        const date = new Date(isoString);
        // Проверяем, валидна ли дата
        if (isNaN(date.getTime())) {
            return isoString; // Возвращаем как есть, если дата некорректна
        }
        const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        return date.toLocaleDateString('ru-RU', options);
    } catch (e) {
        console.error("Error formatting date:", e);
        return isoString; // Возвращаем как есть в случае ошибки
    }
}

// Функция для генерации HTML одного отзыва
function createReviewElement(review) {
    const reviewDiv = document.createElement('div');
    reviewDiv.classList.add('review');
    reviewDiv.dataset.id = review.id; // Сохраняем ID отзыва в data-атрибуте

    let photoHtml = '';
    if (review.photo_path) {
        // Убедитесь, что путь к фото корректен относительно index.php
        // Если uploads находится рядом с index.php, то 'uploads/reviews/...'
        // Если uploads находится на уровень выше, то '../uploads/reviews/...'
        // В вашем случае, если php скрипты в папке php, а uploads в корне, то '../uploads/reviews/'
        const photoUrl = review.photo_path; 
        photoHtml = `<img src="${photoUrl}" alt="Фото к отзыву">`;
    }

 reviewDiv.innerHTML = `
    <div class="review-header">
        <span class="review-author">${escapeHtml(review.author)}</span>
        <div>
            <span class="review-date">${formatDateTime(review.created_at)}</span>
            <button class="delete-button" id="shadow__btn" data-id="${review.id}">Удалить</button>
        </div>
    </div>
    
    <div class="review-content">
        <p id="review-text">${escapeHtml(review.review_text)}</p>
        ${photoHtml}
    </div>
`;
}

// Функция для экранирования HTML-сущностей (защита от XSS)
function escapeHtml(unsafe) {
    if (typeof unsafe !== 'string') return unsafe; // Возвращаем, если это не строка
    return unsafe
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/"/g, "&quot;")
         .replace(/'/g, "&#039;");
 }

// Функция для загрузки и отображения отзывов
async function loadReviews() {
    const reviewsListDiv = document.getElementById('reviewsList');
    reviewsListDiv.innerHTML = '<p class="loading-message">Загрузка отзывов...</p>'; // Сообщение о загрузке

    try {
        const response = await fetch('get_reviews.php'); // Запрашиваем JSON
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        const reviews = await response.json(); // Парсим JSON

        reviewsListDiv.innerHTML = ''; // Очищаем сообщение о загрузке  

        if (!Array.isArray(reviews) || reviews.length === 0) {
            reviewsListDiv.innerHTML = '<p class="loading-message">Отзывов пока нет.</p>';
            return;
        }

        reviews.forEach(review => {
            const reviewElement = createReviewElement(review);
            reviewsListDiv.appendChild(reviewElement);
        });

        // После отрисовки всех отзывов, добавляем обработчики для кнопок удаления  Отзыв успешно
        addDeleteButtonListeners();

    } catch (error) {
        console.error('Failed to load reviews:', error);
        reviewsListDiv.innerHTML = `<p class="error">Не удалось загрузить отзывы. Попробуйте позже.</p>`;
    }
}

// Функция для добавления обработчиков событий кнопкам удаления
function addDeleteButtonListeners() {
    document.querySelectorAll('.delete-button').forEach(button => {
        // Убедимся, что обработчик добавляется только один раз
        if (!button.dataset.listenerAdded) {
            button.addEventListener('click', handleDeleteClick);
            button.dataset.listenerAdded = 'true'; // Помечаем, что обработчик добавлен
        }
    });
}

// Обработчик клика по кнопке "Удалить"
async function handleDeleteClick(event) {
    const button = event.target;
    const reviewId = button.dataset.id;
    const reviewElement = button.closest('.review'); // Находим родительский элемент отзыва

    if (!reviewId || !reviewElement) {
        console.error('Could not find review ID or review element');
        return;
    }

    // Подтверждение удаления
    if (!confirm('Вы уверены, что хотите удалить этот отзыв?')) {
        return;
    }

    try {
        const formData = new FormData();
        formData.append('id', reviewId);

        const response = await fetch('delete_review.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            // Успешно удалено: убираем элемент отзыва со страницы
            reviewElement.remove(); 
            // Можно показать временное уведомление об успехе
            alert('Отзыв успешно удален!'); 
        } else {
            // Ошибка при удалении
            alert(`Ошибка удаления: ${result.message || 'Неизвестная ошибка'}`);
            console.error('Error deleting review:', result.message);
        }

    } catch (error) {
        alert('Ошибка сети при попытке удаления отзыва.');
        console.error('Network error during delete:', error);
    }
}


// --- Обработка отправки формы ---
document.getElementById('reviewForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const messageDiv = document.getElementById('message');
    messageDiv.innerHTML = ''; // Очищаем предыдущие сообщения
    
    // Отключаем кнопку отправки, чтобы избежать повторных кликов
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const response = await fetch('submit_review.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            messageDiv.innerHTML = `<p class="success">${result.message}</p>`;
            this.reset(); // Очищаем форму
            
            // Обновляем список отзывов, чтобы показать новый отзыв
            await loadReviews(); 
        } else {
            messageDiv.innerHTML = `<p class="error">${result.message}</p>`;
        }
    } catch (error) {
        console.error('Failed to submit review:', error);
        messageDiv.innerHTML = `<p class="error">Ошибка при отправке отзыва. Проверьте консоль.</p>`;
    } finally {
         // Включаем кнопку обратно
        submitButton.disabled = false;
    }
});

// --- Инициализация ---
// Загружаем отзывы при первой загрузке страницы
document.addEventListener('DOMContentLoaded', loadReviews);


// Функция для отрисовки одного отзыва
        function renderReview(review) {
            const reviewDiv = document.createElement('div');
            reviewDiv.className = 'review';
            reviewDiv.setAttribute('data-id', review.id); // Добавляем data-id для кнопки удаления

            let reviewContent = `
                <div class="review-header">
                    <strong>${review.author}</strong>
                    <span>${new Date(review.created_at).toLocaleDateString()}</span>
                </div>
                <p>${review.review_text}</p>
            `;

            // Добавляем фото, если оно есть
            if (review.photo_path) {
                // Путь к фото должен быть корректным относительно index.php
                // Если uploads находится рядом с index.php, то просто 'uploads/reviews/...'
                // Если uploads находится на уровень выше, то '../uploads/reviews/...'
                // Уточни путь, если фото не отображается
                const photoUrl = review.photo_path; // Предполагаем, что photo_path уже относительный и корректный
                reviewContent += `<img src="${photoUrl}" alt="Фото к отзыву">`;
            }
            
            // Добавляем кнопку удаления
            reviewContent += `<button class="delete-button" id="shadow__btn" onclick="deleteReview(${review.id})">Удалить</button>`;

            reviewDiv.innerHTML = reviewContent;
            return reviewDiv;
        }

        // Функция для загрузки всех отзывов
        async function loadReviews() {
            const reviewsList = document.getElementById('reviewsList');
            reviewsList.innerHTML = ''; // Очищаем текущий список
            const messageDiv = document.getElementById('message'); // Для сообщений формы

            try {
                const response = await fetch('get_reviews.php');
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                const data = await response.json();

                if (data.success && Array.isArray(data.data)) {
                    if (data.data.length === 0) {
                        reviewsList.innerHTML = '<p>Пока нет ни одного отзыва.</p>';
                    } else {
                        data.data.forEach(review => {
                            reviewsList.appendChild(renderReview(review));
                        });
                    }
                } else {
                    // Если success = false или data не массив
                    messageDiv.innerHTML = `<p class="error">${data.message || 'Не удалось загрузить отзывы.'}</p>`;
                    reviewsList.innerHTML = '<p>Не удалось загрузить отзывы. Попробуйте позже.</p>';
                }
            } catch (error) {
                console.error('Failed to load reviews:', error);
                messageDiv.innerHTML = `<p class="error">Ошибка при загрузке отзывов: ${error.message}</p>`;
                reviewsList.innerHTML = '<p>Не удалось загрузить отзывы. Попробуйте позже.</p>';
            }
        }

        // Функция для удаления отзыва
        async function deleteReview(id) {
            if (!confirm('Вы уверены, что хотите удалить этот отзыв?')) {
                return; // Отмена удаления
            }

            const formData = new FormData();
            formData.append('id', id);
            const messageDiv = document.getElementById('message'); // Для сообщений формы

            try {
                const response = await fetch('delete_review.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    // Отзыв удален, обновляем список
                    loadReviews();
                    messageDiv.innerHTML = `<p class="success">${result.message}</p>`;
                    // Стираем сообщение через некоторое время
                    setTimeout(() => { messageDiv.innerHTML = ''; }, 3000);
                } else {
                    messageDiv.innerHTML = `<p class="error">${result.message || 'Ошибка при удалении отзыва.'}</p>`;
                }
            } catch (error) {
                console.error('Error deleting review:', error);
                messageDiv.innerHTML = `<p class="error">Произошла ошибка при удалении отзыва.</p>`;
            }
        }

</script>
<!-- УБЕДИСЬ, ЧТО ПОСЛЕДНИЙ СИМВОЛ В ЭТОМ ФАЙЛЕ - > -->

<!-- ====================== КОНЕЦ БЛОКА ОТЗЫВОВ ====================== -->
 

    <!-- Конец блока "Отзывы" -->






    <style>
        
footer{
    width: 100%;
    height: 250px;

    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-direction: column;

    margin-top: 50px;
    margin-bottom: 0px;



}

.footer-btn{
    display: flex;
    justify-content: space-between;
    align-items: center;

    width: 100%; 

    margin-top: 50px;
}


/* Начало модального окна "О нас" */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    justify-content: center;
    align-items: center;
}

.modal.active {
    display: flex;
}

.modal-content {

    padding: 20px;
    border-radius: 8px;

    width: 70%;
    max-width: 600px;
    position: relative;

    box-shadow: 0 0 20px black;

    margin-left: 75px;

    background-color: rgba(48, 38, 194);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding-bottom: 20px;
    margin-bottom: 20px;
}

.modal-header-h1 {
    color: rgba(251, 255, 0,0.7);
    margin: 0;
    font-size: 24px;

    transition-duration: 0.5s;
}

.modal-header-h1::hover{
    color: rgba(251, 255, 0);
}



p{
    text-align: center;
}


/* Конец модального окна "О нас" */


/* Начало модальоного окна "Связаться с нами в соц сетях" */

.social-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    justify-content: center;
    align-items: center;
}

.social-modal.show {
    display: flex;
}

.modal-wrapper {
    background: rgba(48, 38, 194);
    padding: 20px;
    border-radius: 8px;
    box-shadow:  0 0 50px rgba(251, 255, 0);
    width: 80%;
    max-width: 600px;
    position: relative;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #ddd;
    padding-bottom: 20px;
    margin-bottom: 20px;
}

.modal-header-h2 {
    color: rgba(251, 255, 0,0.7);
    font-size: 24px;
    margin: 0;
}

.modal-header-h2::hover {
    color: rgba(251, 255, 0);
    font-size: 24px;
    margin: 0;
}



/* Стили для иконок социальных сетей */
.icon-container {
    display: flex;
    justify-content: center;
    gap: 80px;
    margin: 30px 0;

}

.social-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border:3px solid rgba(251, 255, 0);
    transition: transform 0.3s;
}

.social-icon:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* Конец модальоного окна "Связаться с нами в соц сетях"  */


/* Начало модальоного окна "Наши номера для связи" */

/* Стили для модального окна */
.phone-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    justify-content: center;
    align-items: center;
}

.phone-modal.visible {
    display: flex;
}

.contact-wrapper {
    background-color: rgba(48, 38, 194);
    padding: 20px;
    border-radius: 8px;
    box-shadow:  0 0 50px rgba(251, 255, 0);
    width: 80%;
    max-width: 600px;
    position: relative;
}

.contact-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding-bottom: 20px;
    margin-bottom: 20px;
}

.contact-header-h2 {
    color: rgba(251, 255, 0,0.7);
    font-size: 24px;
    margin: 0;
    transition-duration: 0.5s;
}

.contact-header-h2::hover{
    color: rgba(251, 255, 0);
}

.contact-close {
    background: #ff6b6b;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s;
}

.contact-close:hover {
    background: #e53e3e;
}

.phone-button {
    background: #007bff;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 6px;
    margin: 15px 0;
    transition: background 0.3s;
}

.phone-button:hover {
    background: #0056b3;
}

/* Стили для списка телефонов */
.phone-list {
    margin: 20px 0;
}

.phone-item {
    margin-bottom: 15px;
}

.phone-label {
    font-weight: bold;
    margin-right: 10px;
}

.phone-number {
    color: #007bff;
    text-decoration: none;
    transition: color 0.3s;
}

.phone-number:hover {
    color: #0056b3;
    text-decoration: underline;
}


/*   */
    </style>

    <footer id="footer">
        <div class="footer-btn">
            <form action="#" class="" >
                    <!-- Кнопка для открытия модального окна -->
                    <button class="shadow__btn" data-modal-open="about-us-modal" style="margin-left: 50px;">
                        О нас
                    </button>
                    <!-- Модальное окно -->
                    <div class="modal" id="about-us-modal"> 
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1>О нас</h1>
                                    <button id="close-modal" class="shadow__btn" style="width: 50px; height: 50px; padding-right:30px;">X</button>
                            </div>
                            <div class="modal-body">
                                <p id="icon-text" style="font-size: 25px; margin-bottom: 20px;">Сайт предназначен для аренды и вступления в игру в залах Калининграда</p>
                                <p id="icon-text">Занимайся спортом вместе с ARZ!</p>
                            </div>
                        </div>
                    </div>             
            </form>

            <script>
                // Сохраняем текущую позицию прокрутки
let currentScrollPosition;

// Функция открытия модального окна
function openModal(modalId) {
    currentScrollPosition = window.pageYOffset; // Сохраняем позицию
    const modal = document.getElementById(modalId);
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Функция закрытия модального окна
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
    
    // Возвращаем позицию прокрутки
    window.scrollTo(0, currentScrollPosition);
}

// Обработчик для кнопки закрытия
document.querySelectorAll('#close-modal').forEach(button => {
    button.addEventListener('click', function(event) {
        event.preventDefault(); // Предотвращаем стандартное поведение
        const modalId = this.closest('.modal').id;
        closeModal(modalId);
    });
});

// Остальные обработчики остаются без изменений
document.querySelectorAll('[data-modal-open]').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const modalId = this.dataset.modalOpen;
        openModal(modalId);
    });
});

// Закрытие при клике вне модального окна
document.addEventListener('click', function(event) {
    const modal = document.querySelector('.modal.active');
    if (modal && event.target === modal) {
        closeModal(modal.id);
    }
});

            </script>

            <form action="https://e.mail.ru/inbox/?back=1%2Falexana1233%40mail.ru" class="">
                <button type="submit" class="shadow__btn">
                    Наша почта
                </button>
            </form>
                <!-- Форма с кнопкой для открытия модального окна -->
                <form action="#" class="social-form">
                    <button id="social-btn" class="shadow__btn" data-modal-open="social-popup">
                        Связаться с нами<br>
                        в социальных сетях
                    </button>
                </form>

                <!-- Модальное окно -->
                <div class="social-modal" id="social-popup">
                    <div class="modal-wrapper">
                        <div class="modal-header">
                            <h1>Наши социальные сети</h1>
                            <button id="modal-exit" class="shadow__btn" style="width: 50px; height: 50px; padding-right:30px;">X</button>
                        </div>
                        <div class="modal-content">
                            <div class="icon-container" style="background-color: rgba(48, 38, 194);">
                               
                                    <img src="/img/telegram-ICON1.png" alt="Telegram" class="social-icon" style="box-shadow: 0 0 50px black" onclick="Telegram()"> 

                                    <script>
                                        function Telegram(){

                                             window.open("https://сюда вставить ссылку на тг", "_blank");
                                            
                                        }
                                    </script>
                                
  
                                    <img src="/img/vk-ICON1.png" alt="ВКонтакте" class="social-icon" style="box-shadow: 0 0 50px black" onclick="vk()">

                                    <script>                                        
                                        function vk(){

                                             window.open("https://сюда вставить ссылку на vk", "_blank");
                                            
                                        }</script>
                                

                                    <img src="/img/github-full-ICON3.png" class="social-icon" style="box-shadow: 0 0 50px black" onclick="GitHub()">

                                    <script>                                        
                                        function GitHub(){

                                             window.open("https://сюда вставить ссылку на github", "_blank");
                                            
                                        }</script>

                            </div>
                        </div>
                    </div>
                </div>

                <script>// Функция открытия модального окна
                function openSocialModal(modalId) {
                    const modal = document.getElementById(modalId);
                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }

                // Функция закрытия модального окна
                function closeSocialModal(modalId) {
                    const modal = document.getElementById(modalId);
                    modal.classList.remove('show');
                    document.body.style.overflow = 'auto';
                }

                // Обработчик для кнопки открытия
                document.querySelector('#social-btn').addEventListener('click', function(e) {
                    e.preventDefault();
                    openSocialModal('social-popup');
                });

                // Обработчик для кнопки закрытия
                document.querySelectorAll('#modal-exit').forEach(button => {
                    button.addEventListener('click', function() {
                        const modalId = this.closest('.social-modal').id;
                        closeSocialModal(modalId);
                    });
                });

                // Закрытие при клике вне модального окна
                document.addEventListener('click', function(event) {
                    const modal = document.querySelector('.social-modal.show');
                    
                    if (modal && event.target === modal) {
                        closeSocialModal(modal.id);
                    }
                });

                // Обработка клавиши Escape
                window.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape') {
                        const modal = document.querySelector('.social-modal.show');
                        if (modal) {
                            closeSocialModal(modal.id);
                        }
                    }
                });
                </script>


            <form action="https://vk.com/cashokk" class="">
                <button type="submit" class="shadow__btn">
                    Нашa служба<br>
                    поддержки
                </button>
            </form>
            


<!-- Форма с кнопкой для открытия модального окна -->
<form action="#" class="phone-form">
    <button type="submit" id="phone-button" class="shadow__btn" data-modal-open="phone-popup">
        Наши номера<br>
        для связи
    </button>
</form>

<!-- Модальное окно -->
<div class="phone-modal" id="phone-popup">
    <div class="contact-wrapper">
        <div class="contact-header">
            <h1>Наши номера для связи</h1>
            <button id="contact-close" class="shadow__btn" style="width: 50px; height: 50px; padding-right:30px;">X</button>
        </div>
        <div class="contact-content">
            <div class="phone-list">
                <div class="phone-item">
                    <span class="phone-label" id="icon-text">Основной номер:</span>
                    <a href="#" id="icon-text">+7 (962) 268-19-53</a>
                </div>
                <div class="phone-item">
                    <span class="phone-label" id="icon-text">Дополнительный номер:</span>
                    <a href="#" id="icon-text">+7 (952) 789-11-21</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>// Функция открытия модального окна
function openPhoneModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.add('visible');
    document.body.style.overflow = 'hidden';
}

// Функция закрытия модального окна
function closePhoneModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.remove('visible');
    document.body.style.overflow = 'auto';
}

// Обработчик для кнопки открытия
document.querySelector('#phone-button').addEventListener('click', function(e) {
    e.preventDefault(); // предотвращаем отправку формы
    openPhoneModal('phone-popup');
});

// Обработчик для кнопки закрытия
document.querySelectorAll('#contact-close').forEach(button => {
    button.addEventListener('click', function() {
        const modalId = this.closest('.phone-modal').id;
        closePhoneModal(modalId);
    });
});

// Закрытие при клике вне модального окна
document.addEventListener('click', function(event) {
    const modal = document.querySelector('.phone-modal.visible');
    
    if (modal && event.target === modal) {
        closePhoneModal(modal.id);
    }
});

// Обработка клавиши Escape
window.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.querySelector('.phone-modal.visible');
        if (modal) {
            closePhoneModal(modal.id);
        }
    }
});
</script>

<style>
    /* Стили для модального окна */
.modal1 {
    display: none; 
    position: fixed; 
    z-index: 1000; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    background-color: rgba(0,0,0,0.5); 
}

.modal-content1 {
    background-color: rgba(48, 38, 194);
    margin: 10% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
    max-width: 600px;
    border-radius: 10px;
    color: #333;
}

.close-modal {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;

    padding-left:20px;
}

.close-modal:hover {
    color: black;
}

.policy-text>p{
    max-height: 400px;
    overflow-y: auto;
    margin-top: 15px;

    text-align: left;  
    
    
    color:rgba(251, 255, 0, 0.7);

    transition:0.5s;
}

.policy-text>p:hover{
    color:rgba(251, 255, 0, 0.9);
}
</style>

<!-- Кнопка -->
<button type="button" style="margin-right: 50px;" class="shadow__btn" id="openPolicy"> 
    Политика<br>конфиденциальности
</button>

<!-- Модальное окно -->
<div id="policyModal" class="modal1">
    <div class="modal-content1">

        <div class="contact-header">
            <h1>Политика конфиденциальности</h1>
            <button id="shadow__btn" class="close-modal" style="width: 50px; height: 50px; padding-right:30px;">X</button>
        </div>
        
        <div class="policy-text">
            <p>Общие положения
                    Настоящая политика обработки персональных данных составлена в соответствии с требованиями Федерального закона от 27.07.2006. №152-ФЗ «О персональных данных» и определяет порядок обработки персональных данных и меры по обеспечению безопасности персональных данных, предпринимаемые сервисом бронирования волейбольных залов в Калининграде (далее — Оператор).<br><br>
            <p> Оператор ставит своей важнейшей целью и условием осуществления своей деятельности соблюдение прав и свобод человека и гражданина при обработке его персональных данных, в том числе защиты прав на неприкосновенность частной жизни, личную и семейную тайну.</p><br></p>       
        <br>    <p>Персональные данные, которые обрабатывает Оператор<br>
                Оператор может обрабатывать следующие персональные данные:<br><br>
                1.Имя пользователя;<br>
                2.Адрес электронной почты;<br>
                3.Данные о дате и времени бронирования спортивных площадок.</p><br>
        </div>
    </div>
</div>    


<script>
    document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById("policyModal");
    const btn = document.getElementById("openPolicy");
    const button = document.getElementsByClassName("close-modal")[0];

    // Открыть окно
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // Закрыть при клике на крестик
    button.onclick = function() {
        modal.style.display = "none";
    }

    // Закрыть при клике вне окна
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
});
</script>



        </div>            
        <p id="icon-text" style="margin-bottom: 30px; font-size: 12px;">
                © Все права защищены "ARZ Аренда волейбольных залов Калининград"<br>
            «Сведения носят информационный характер и не являются публичной офертой».</p>



    </footer>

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