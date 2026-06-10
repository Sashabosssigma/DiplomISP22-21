<?php
// submit_review.php

// Убедись, что путь к db.php правильный.
// Если db.php находится в той же папке (php/), то 'db.php'
// Если db.php находится в корневой папке (DiplomSaitTwoDemo/), то '../db.php'
require_once 'db.php'; // <-- Убедись, что этот путь верный!

header('Content-Type: application/json');

$uploadDir = 'uploads/reviews/'; // Папка для загрузки фото

// Создаём папку, если её нет
if (!is_dir($uploadDir)) {
    // Попытка создать папку с правами на запись
    if (!mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        // Если не удалось создать папку, возвращаем ошибку
        echo json_encode([
            'success' => false,
            'message' => 'Не удалось создать папку для загрузки фотографий. Проверьте права доступа на сервере.'
        ]);
        exit;
    }
}

$name = trim($_POST['name'] ?? '');
$text = trim($_POST['text'] ?? '');
$photoPath = ''; // Путь к фото по умолчанию пустой

// Проверка обязательных полей
if (empty($name) || empty($text)) {
    echo json_encode(['success' => false, 'message' => 'Пожалуйста, заполните поля "Имя" и "Отзыв".']);
    exit;
}

// --- Обработка загрузки фото ---
$uploaded = false; // Флаг успешной загрузки
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['photo'];
    $originalName = basename($file['name']); // Базовое имя файла
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp']; // Разрешенные расширения

    // Проверяем, что расширение файла разрешено
    if (in_array($ext, $allowed)) {
        // Генерируем уникальное имя файла, чтобы избежать перезаписи
        // Используем таймстемп и случайное число
        $uniqueName = time() . '_' . uniqid('', true) . '.' . $ext;
        $targetPath = $uploadDir . $uniqueName; // Полный путь к файлу на сервере

        // Перемещаем загруженный файл в папку uploads/reviews/
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $photoPath = $targetPath; // Сохраняем путь к файлу
            $uploaded = true;
        } else {
            // Если не удалось переместить файл
            error_log("Failed to move uploaded file to: " . $targetPath); // Логируем ошибку
            // Можно вернуть ошибку пользователю, но часто это необязательно,
            // если фото не является обязательным полем.
            // echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении файла изображения.']);
            // exit;
        }
    } else {
        // Если расширение файла не разрешено
        echo json_encode(['success' => false, 'message' => 'Недопустимый формат файла изображения. Разрешены: jpg, jpeg, png, webp.']);
        exit;
    }
} elseif (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    // Обработка других ошибок загрузки файла (кроме случая, когда файл не был выбран)
    $errorCode = $_FILES['photo']['error'];
    $errorMessage = 'Неизвестная ошибка загрузки файла.';
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $errorMessage = 'Превышен максимальный размер файла.';
            break;
        case UPLOAD_ERR_PARTIAL:
            $errorMessage = 'Файл был загружен только частично.';
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            $errorMessage = 'Отсутствует временная папка для загрузки файлов.';
            break;
        case UPLOAD_ERR_CANT_WRITE:
            $errorMessage = 'Ошибка записи файла на диск.';
            break;
        case UPLOAD_ERR_EXTENSION:
            $errorMessage = 'Загрузка файла остановлена из-за расширения.';
            break;
    }
    echo json_encode(['success' => false, 'message' => $errorMessage]);
    exit;
}

// --- Сохранение в базу данных ---
try {
    $pdo = getDbConnection(); // Получаем соединение с БД из db.php

    // Подготавливаем SQL-запрос для вставки данных
    // Обратите внимание на :photo, который может быть NULL, если фото не загружено
    $sql = "INSERT INTO reviews (author, review_text, photo_path, created_at) VALUES (:author, :review_text, :photo_path, NOW())";
    $stmt = $pdo->prepare($sql);

    // Привязываем параметры
    $stmt->bindParam(':author', $name, PDO::PARAM_STR);
    $stmt->bindParam(':review_text', $text, PDO::PARAM_STR);
    
    // Если фото было успешно загружено, привязываем путь, иначе привязываем NULL
    if ($uploaded || !empty($photoPath)) {
        $stmt->bindParam(':photo_path', $photoPath, PDO::PARAM_STR);
    } else {
        $nullVar = null;
        $stmt->bindParam(':photo_path', $nullVar, PDO::PARAM_NULL);
    }

    // Выполняем запрос
    if ($stmt->execute()) {
        // Если всё прошло успешно
        echo json_encode([
            'success' => true,
            'message' => 'Отзыв успешно опубликован!'
        ]);
    } else {
        // Если произошла ошибка при выполнении запроса
        error_log("Database Error in submit_review.php: Failed to execute insert statement.");
        echo json_encode([
            'success' => false,
            'message' => 'Ошибка при сохранении отзыва в базе данных.'
        ]);
    }

} catch (\PDOException $e) {
    // Логируем ошибку базы данных
    error_log("Database Error in submit_review.php: " . $e->getMessage());
    // Если фото было загружено, но не удалось сохранить в БД, удаляем его
    if ($uploaded && !empty($photoPath) && file_exists($photoPath)) {
        unlink($photoPath); // Удаляем ненужный файл
    }
    echo json_encode(['success' => false, 'message' => 'Произошла ошибка базы данных. Попробуйте позже.']);
} catch (\Exception $e) {
    // Обработка других возможных ошибок
    error_log("General Error in submit_review.php: " . $e->getMessage());
    if ($uploaded && !empty($photoPath) && file_exists($photoPath)) {
        unlink($photoPath);
    }
    echo json_encode(['success' => false, 'message' => 'Произошла непредвиденная ошибка.']);
}
// Нет закрывающего ?>