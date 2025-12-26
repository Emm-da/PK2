<?php
require_once 'config/database.php';

// Получение продуктов
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Магазин - Glamour Cosmetics</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Стили для переключения видов */
        .view-toggle {
            display: flex;
            gap: 10px;
            margin: 20px 0 30px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            justify-content: center;
        }
        
        .view-btn {
            padding: 12px 25px;
            background: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .view-btn:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
        }
        
        .view-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }
        
        .view-content {
            margin-top: 20px;
        }
        
        .hidden {
            display: none !important;
        }
        
        /* Стили для табличного вида */
        .products-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .products-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .products-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        .products-table tr:hover {
            background: #f8f9fa;
        }
        
        .table-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border-radius: 8px;
            padding: 5px;
            background: #f8f9fa;
        }
        
        /* Стили для сетки */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .product-image {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            padding: 20px;
        }
        
        .product-image img {
            max-width: 100%;
            max-height: 180px;
            width: auto;
            height: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-card-content {
            padding: 20px;
            flex-grow: 1;
        }
        
        .product-card h3 {
            margin: 0 0 10px 0;
            font-size: 1.1rem;
            color: #333;
            line-height: 1.4;
            min-height: 2.8rem;
        }
        
        .product-card p {
            color: #666;
            margin: 0 0 15px 0;
            font-size: 0.95rem;
            line-height: 1.5;
            flex-grow: 1;
        }
        
        .product-actions {
            padding: 0 20px 20px;
            display: flex;
            gap: 10px;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .view-toggle {
                flex-direction: column;
                align-items: center;
            }
            
            .view-btn {
                width: 100%;
                max-width: 250px;
                justify-content: center;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .products-table {
                display: block;
                overflow-x: auto;
            }
        }
        
        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .product-card {
                max-width: 350px;
                margin: 0 auto;
            }
        }
    </style>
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
                    <li><a href="shop.php" class="active"><i class="fas fa-shopping-bag"></i> Магазин</a></li>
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

    <main class="container">
        <h1>Наша продукция</h1>
        
        <!-- Переключение режимов просмотра -->
        <div class="view-toggle">
            <button id="tableViewBtn" class="view-btn active"><i class="fas fa-table"></i> Таблица</button>
            <button id="gridViewBtn" class="view-btn"><i class="fas fa-th"></i> Сетка</button>
        </div>

        <!-- Табличный вид -->
        <div id="tableView" class="view-content">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Изображение</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $product): ?>
                    <tr>
                        <td><img src="images/<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="table-img"></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['description']); ?></td>
                        <td class="price"><?php echo number_format($product['price'], 2, ',', ' '); ?> ₽</td>
                        <td>
                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-small">Подробнее</a>
                            <?php if(isset($_SESSION['user_id'])): ?>
                            <button class="btn-small wishlist-btn" data-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-heart"></i> В список
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Вид сеткой -->
        <div id="gridView" class="view-content hidden">
            <div class="products-grid">
                <?php foreach($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/<?php echo $product['image_url']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-card-content">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                        <p class="price"><?php echo number_format($product['price'], 2, ',', ' '); ?> ₽</p>
                    </div>
                    <div class="product-actions">
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-small">Подробнее</a>
                        <?php if(isset($_SESSION['user_id'])): ?>
                        <button class="btn-small wishlist-btn" data-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-heart"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <!-- Модальное окно списка покупок -->
    <div id="wishlist-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Мой список покупок</h2>
            <div id="wishlist-items"></div>
        </div>
    </div>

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

    <script>
    // Функция для переключения видов
    function initViewToggle() {
        const tableViewBtn = document.getElementById('tableViewBtn');
        const gridViewBtn = document.getElementById('gridViewBtn');
        const tableView = document.getElementById('tableView');
        const gridView = document.getElementById('gridView');
        
        if (!tableViewBtn || !gridViewBtn || !tableView || !gridView) {
            console.error('Не найдены элементы для переключения видов');
            return;
        }
        
        // Табличный вид
        tableViewBtn.addEventListener('click', () => {
            tableView.classList.remove('hidden');
            gridView.classList.add('hidden');
            tableViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
        });
        
        // Вид сеткой
        gridViewBtn.addEventListener('click', () => {
            tableView.classList.add('hidden');
            gridView.classList.remove('hidden');
            tableViewBtn.classList.remove('active');
            gridViewBtn.classList.add('active');
        });
        
        console.log('Функция переключения видов инициализирована');
    }
    
    // Инициализация при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        initViewToggle();
        
        // Проверка, что все элементы существуют
        console.log('tableViewBtn:', document.getElementById('tableViewBtn'));
        console.log('gridViewBtn:', document.getElementById('gridViewBtn'));
        console.log('tableView:', document.getElementById('tableView'));
        console.log('gridView:', document.getElementById('gridView'));
    });
    </script>
    
    <script src="js/script.js"></script>
</body>
</html>