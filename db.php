<?php
    // db.php

    // Настройки базы данных - ЗАМЕНИ НА СВОИ РЕАЛЬНЫЕ ДАННЫЕ!
    define('DB_HOST', '127.0.0.1');       // Хост (обычно localhost)
    define('DB_NAME', 'DiplomBD'); // Название вашей БД
    define('DB_USER', 'root');     // Ваше имя пользователя БД
    define('DB_PASS', '');     // Ваш пароль БД

    // Путь для сохранения загруженных изображений
    // Убедитесь, что папка 'uploads' существует в той же директории, где находится db.php
    // и имеет права на запись для веб-сервера.
    // УБЕРИТЕ __DIR__ . '/' если папка uploads находится в корне сайта, а db.php в подпапке.
    // Пример для корневой папки: define('UPLOAD_DIR', __DIR__ . '/../uploads/');
    // Пример если uploads и db.php в одной папке: define('UPLOAD_DIR', __DIR__ . '/uploads/');
    define('UPLOAD_DIR', __DIR__ . '/uploads/'); // <-- ПРОВЕРЬ ЭТОТ ПУТЬ!

    // Включаем отображение ошибок для отладки (убрать в продакшене)
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Переменная для объекта PDO соединения
    $pdo = null;

    try {
        // Создание строки DSN (Data Source Name)
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

        // Опции PDO
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Режим ошибок - выбрасывать исключения
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Режим выборки по умолчанию - ассоциативный массив
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Отключение эмуляции подготовленных запросов
        ];

        // Создание объекта PDO
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    } catch (\PDOException $e) {
        // В случае ошибки подключения, логируем ошибку и возвращаем JSON-ответ
        error_log("Database Connection Error: " . $e->getMessage()); 
        // В продакшене лучше не выводить конкретное сообщение пользователю, а общее
        // sendErrorResponse('Не удалось подключиться к базе данных. Попробуйте позже.', 500); 
        // Для отладки пока можно оставить вывод ошибки
        die("Ошибка подключения к базе данных: " . $e->getMessage()); // <-- Временно для отладки! Замени на sendErrorResponse позже.
    }

    // --- Функция для очистки ввода ---
    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8'); // Важно для предотвращения XSS
        return $data;
    }

    // --- Функция для обработки ошибок и возврата JSON ---
    function sendErrorResponse($message, $http_status = 400) {
        http_response_code($http_status);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $message]);
        exit; // Завершаем выполнение скрипта
    }

    // --- Функция для возврата успешного JSON ответа ---
    function sendSuccessResponse($data = [], $message = 'Успешно') {
        header('Content-Type: application/json');
        echo json_encode(array_merge(['success' => true, 'message' => $message], $data));
        exit;
    }
    
    // --- Глобальная функция для получения PDO ---
    // Эта функция должна быть вызываемой из других скриптов, 
    // поэтому ее нужно определить после того, как $pdo установлено.
    function getDbConnection() {
        global $pdo; // Используем глобальную переменную $pdo
        if ($pdo === null) {
            // Если $pdo почему-то null (хотя в catch мы обрабатываем ошибку),
            // попробуем переподключиться или выдать ошибку.
            error_log("PDO connection is null in getDbConnection(). Attempting to re-establish.");
            // Здесь можно повторить логику подключения, но лучше гарантировать,
            // что $pdo установлено в начале файла.
            // Если все еще null, значит, была ошибка подключения, которую мы должны были обработать.
            // Выдадим ошибку, чтобы не продолжать работу с невалидным соединением.
            sendErrorResponse('Критическая ошибка: соединение с базой данных недоступно.', 500);
        }
        return $pdo;
    }

    ?>