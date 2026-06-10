<?php
    // get_reviews.php

    // Убедись, что путь к db.php правильный.
    // Если db.php находится в той же папке (php/), то 'db.php'
    // Если db.php находится в корневой папке (DiplomSaitTwoDemo/), то '../db.php'
    require_once 'db.php'; // <-- Убедись, что этот путь верный!

    // Устанавливаем заголовок, что возвращаем JSON
    header('Content-Type: application/json');

    $response = ['success' => false, 'data' => [], 'message' => '']; // Структура ответа

    try {
        $pdo = getDbConnection(); // Функция из db.php, которая возвращает PDO соединение

        // Запрашиваем все отзывы, включая ID
        // Обрати внимание: если в таблице есть поле 'id', то оно будет в результате
        $stmt = $pdo->query("SELECT id, author, review_text, photo_path, created_at FROM reviews ORDER BY created_at DESC");
        $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC); // Получаем как ассоциативный массив

        $response['success'] = true;
        $response['data'] = $reviews;
        // $response['message'] = 'Отзывы успешно загружены.'; // Можно раскомментировать, если нужно сообщение

    } catch (\PDOException $e) {
        // В случае ошибки базы данных, возвращаем JSON с ошибкой
        error_log("Database Error in get_reviews.php: " . $e->getMessage()); // Логируем ошибку на сервере
        http_response_code(500); // Internal Server Error
        $response['message'] = 'Произошла ошибка при получении отзывов.';
    } catch (\Exception $e) {
        // Обработка других возможных ошибок
        error_log("General Error in get_reviews.php: " . $e->getMessage());
        http_response_code(500);
        $response['message'] = 'Произошла непредвиденная ошибка.';
    }

    // Выводим ответ в формате JSON
    echo json_encode($response);

    
    // Нет закрывающего ?>