<?php
require_once 'config/database.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if(empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Все поля обязательны']);
        exit;
    }
    
    // В реальном проекте здесь была бы отправка email или сохранение в БД
    // Для примера просто возвращаем успех
    
    echo json_encode(['success' => true, 'message' => 'Сообщение отправлено']);
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
}
?>