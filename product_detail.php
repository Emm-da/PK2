<?php
require_once 'config/database.php';

$product_id = $_GET['id'] ?? 1;

// Получение информации о продукте
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Получение характеристик продукта
$features_stmt = $pdo->prepare("SELECT * FROM product_features WHERE product_id = ?");
$features_stmt->execute([$product_id]);
$features = $features_stmt->fetchAll(PDO::FETCH_ASSOC);

if(!$product) {
    die("Продукт не найден");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Glamour Cosmetics</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-spa"></i>
                <h1>Glamour Cosmetics</h1>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Главная</a></li>
                    <li><a href="shop.php"><i class="fas fa-shopping-bag"></i> Магазин</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> О нас</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="#" id="wishlist-toggle"><i class="fas fa-heart"></i> Список покупок</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
                    <?php else: ?>
                        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Войти</a></li>
                        <li><a href="register.php"><i class="fas fa-user-plus"></i> Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
<!-- Модальное окно списка покупок -->
    <div id="wishlist-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Мой список покупок</h2>
            <div id="wishlist-items"></div>
        </div>
    </div>
    <main class="container">
        <div class="product-detail">
            <div class="product-images">
                <img src="images/<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="main-image">
            </div>
            
            <div class="product-info">
                <h1><?php echo $product['name']; ?></h1>
                <p class="category">Категория: <?php echo $product['category_name']; ?></p>
                <p class="price"><?php echo number_format($product['price'], 2, ',', ' '); ?> ₽</p>
                
                <div class="stock-info">
                    <p>В наличии: <span class="stock <?php echo $product['stock'] > 10 ? 'in-stock' : ($product['stock'] > 0 ? 'low-stock' : 'out-of-stock'); ?>">
                        <?php echo $product['stock']; ?> шт.
                    </span></p>
                </div>
                
                <div class="product-description">
                    <h3>Описание</h3>
                    <p><?php echo $product['detailed_description']; ?></p>
                </div>
                
                <div class="product-features">
                    <h3>Характеристики</h3>
                    <table>
                        <?php foreach($features as $feature): ?>
                        <tr>
                            <td><strong><?php echo $feature['feature_name']; ?>:</strong></td>
                            <td><?php echo $feature['feature_value']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                
                <div class="product-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="btn wishlist-btn" data-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-heart"></i> Добавить в список покупок
                    </button>
                    <?php else: ?>
                    <p><a href="login.php">Войдите</a>, чтобы добавлять товары в список покупок</p>
                    <?php endif; ?>
                    <a href="shop.php" class="btn btn-secondary">Вернуться в магазин</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Glamour Cosmetics</h3>
                    <p>Ваш гид в мире красоты и ухода</p>
                </div>
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Москва, ул. Красивая, 123</p>
                    <p><i class="fas fa-phone"></i> +7 (999) 123-45-67</p>
                    <p><i class="fas fa-envelope"></i> info@glamourcosmetics.ru</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Glamour Cosmetics. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>