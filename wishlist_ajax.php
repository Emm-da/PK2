<?php
require_once 'config/database.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch($action) {
    case 'add':
        if(isset($_POST['product_id'])) {
            $product_id = intval($_POST['product_id']);
            $user_id = $_SESSION['user_id'];
            
            // Проверяем, не добавлен ли уже товар
            $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$user_id, $product_id]);
            
            if($stmt->rowCount() == 0) {
                $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
                if($stmt->execute([$user_id, $product_id])) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Ошибка добавления']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Товар уже в списке']);
            }
        }
        break;
        
    case 'remove':
        if(isset($_POST['wishlist_id'])) {
            $wishlist_id = intval($_POST['wishlist_id']);
            $user_id = $_SESSION['user_id'];
            
            $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
            if($stmt->execute([$wishlist_id, $user_id])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
        }
        break;
        
    case 'get':
        $user_id = $_SESSION['user_id'];
        $stmt = $pdo->prepare("SELECT w.id, p.name, p.price FROM wishlist w 
                              JOIN products p ON w.product_id = p.id 
                              WHERE w.user_id = ? ORDER BY w.added_at DESC");
        $stmt->execute([$user_id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'items' => $items]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
}
?>