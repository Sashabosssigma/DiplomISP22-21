 <?php
    // delete_review.php

    require_once 'db.php'; // Подключаем файл для работы с БД

    header('Content-Type: application/json');

    $response = ['success' => false, 'message' => ''];

    // Проверяем, что запрос методом POST и есть ID отзыва
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
        http_response_code(400); // Bad Request
        $response['message'] = 'Некорректный запрос. Отсутствует ID отзыва.';
        echo json_encode($response);
        exit;
    }

    // Очищаем ID (удаляем все, кроме цифр)
    $reviewId = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);

    // Проверяем, что ID является корректным числом
    if (!filter_var($reviewId, FILTER_VALIDATE_INT) || $reviewId <= 0) {
        http_response_code(400); // Bad Request
        $response['message'] = 'Некорректный ID отзыва.';
        echo json_encode($response);
        exit;
    }

    try {
        $pdo = getDbConnection();

        // --- Дополнительно: Удаляем файл фото, если он есть ---
        // Получаем путь к файлу перед удалением записи из БД
        $stmtSelect = $pdo->prepare("SELECT photo_path FROM reviews WHERE id = :id");
        $stmtSelect->execute([':id' => $reviewId]);
        $review = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        $photoPathToDelete = null;
        if ($review && !empty($review['photo_path'])) {
            // Убедись, что путь правильный относительно папки, где лежит delete_review.php
            // Например, если uploads/reviews/ лежит рядом с index.php, а delete_review.php в папке php/,
            // то путь будет '../uploads/reviews/...'
            $photoPathToDelete = '../' . $review['photo_path']; 
        }
        // --- Конец дополнительно ---

        // Подготавливаем и выполняем запрос на удаление
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = :id");
        $deleted = $stmt->execute([':id' => $reviewId]);

        if ($deleted && $stmt->rowCount() > 0) { // Проверяем, что действительно что-то было удалено
            $response['success'] = true;
            $response['message'] = 'Отзыв успешно удален.';

            // --- Удаляем файл фото, если он был ---
            if ($photoPathToDelete && file_exists($photoPathToDelete)) {
                if (!unlink($photoPathToDelete)) {
                    // Логируем ошибку, но не делаем отзыв неуспешным
                    error_log("Failed to delete review photo file: " . $photoPathToDelete);
                }
            }
            // --- Конец удаления фото ---

        } elseif ($deleted && $stmt->rowCount() === 0) {
             http_response_code(404); // Not Found
             $response['message'] = 'Отзыв с указанным ID не найден.';
        } else {
            http_response_code(500); // Internal Server Error
            $response['message'] = 'Ошибка при удалении отзыва.';
        }

    } catch (\PDOException $e) {
        // Логируем ошибку
        error_log("Database Error in delete_review.php: " . $e->getMessage());
        http_response_code(500);
        $response['message'] = 'Произошла ошибка базы данных.';
    } catch (\Exception $e) {
        error_log("General Error in delete_review.php: " . $e->getMessage());
        http_response_code(500);
        $response['message'] = 'Произошла непредвиденная ошибка.';
    }

    echo json_encode($response);
    // Нет закрывающего ?>