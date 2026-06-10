<?php
// save_bookings.php

// Разрешаем запросы только POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Получаем JSON данные
    $input = file_get_contents('php://input');
    $bookings = json_decode($input, true);

    // Проверяем, что данные — это массив
    if (is_array($bookings)) {
        // Сохраняем в файл
        if (file_put_contents('bookingsData.json', json_encode($bookings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            echo json_encode(['success' => true]);
            exit;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Не удалось записать файл']);
            exit;
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неверные данные']);
        exit;
    }
} 

// Если пришёл не POST запрос
http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Метод не разрешён']);
?>