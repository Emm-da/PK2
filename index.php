<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glamour Cosmetics - Магазин косметики</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Шапка сайта -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-spa"></i>
                <h1>Glamour Cosmetics</h1>
            </div>
            
            <nav class="navbar">
                <ul>
                    <li><a href="index.php" class="active"><i class="fas fa-home"></i> Главная</a></li>
                    <li><a href="shop.php"><i class="fas fa-shopping-bag"></i> Магазин</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> О нас</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="#" id="wishlist-toggle"><i class="fas fa-heart"></i> Список покупок</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
                        <li class="user-welcome">Привет, <?php echo htmlspecialchars($_SESSION['username']); ?>!</li>
                    <?php else: ?>
                        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Войти</a></li>
                        <li><a href="register.php"><i class="fas fa-user-plus"></i> Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Слайд-шоу -->
<section class="slideshow">
    <div class="slideshow-container">
        <!-- Слайды -->
        <div class="slide active">
            <div class="slide-image" style="background-image: url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80')"></div>
            <div class="slide-content">
                <h2>Премиальная косметика</h2>
                <p>Откройте для себя мир красоты и ухода</p>
                <a href="shop.php" class="btn btn-slide">В магазин</a>
            </div>
        </div>
        <div class="slide">
            <div class="slide-image" style="background-image: url('https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80')"></div>
            <div class="slide-content">
                <h2>Новая коллекция</h2>
                <p>Осенние оттенки уже в продаже</p>
                <a href="shop.php" class="btn btn-slide">Смотреть новинки</a>
            </div>
        </div>
        <div class="slide">
            <div class="slide-image" style="background-image: url('https://images.unsplash.com/photo-1571781926291-c477ebfd024b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80')"></div>
            <div class="slide-content">
                <h2>Идеальная кожа начинается сегодня</h2>
                <p>Откройте мир профессионального ухода за лицом</p>
                <a href="shop.php" class="btn btn-slide">Подобрать уход</a>
            </div>
        </div>
        
        <!-- Кнопки навигации -->
        <button class="slide-btn prev" aria-label="Предыдущий слайд">❮</button>
        <button class="slide-btn next" aria-label="Следующий слайд">❯</button>
        
        <!-- Индикаторы (точки) -->
        <div class="dots-container">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
        
        <!-- Пауза/продолжить -->
        <button class="slide-control pause-btn" aria-label="Пауза слайд-шоу">
            <i class="fas fa-pause"></i>
        </button>
    </div>
</section>

    <!-- Основное содержимое -->
    <main class="container">
        <section class="intro">
            <h2>Добро пожаловать в Glamour Cosmetics</h2>
            <p>Мы предлагаем широкий ассортимент качественной косметики от ведущих брендов. Наша миссия - помочь каждой женщине раскрыть свою естественную красоту.</p>
        </section>

        <section class="categories">
            <h2>Категории товаров</h2>
            <div class="category-grid">
                <div class="category-card">
                    <i class="fas fa-smile"></i>
                    <h3>Уход за лицом</h3>
                    <p>Кремы, сыворотки, очищающие средства</p>
                </div>
                <div class="category-card">
                    <i class="fas fa-palette"></i>
                    <h3>Макияж</h3>
                    <p>Помады, тени, тональные средства</p>
                </div>
                <div class="category-card">
                    <i class="fas fa-wind"></i>
                    <h3>Парфюмерия</h3>
                    <p>Ароматы на любой вкус</p>
                </div>
                <div class="category-card">
                    <i class="fas fa-spa"></i>
                    <h3>Уход за телом</h3>
                    <p>Лосьоны, скрабы, масла</p>
                </div>
            </div>
        </section>

        <section class="featured-products">
            <h2>Популярные товары</h2>
            <div class="products-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM products LIMIT 4");
                while($product = $stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <h3><?php echo $product['name']; ?></h3>
                    <p class="price"><?php echo number_format($product['price'], 2, ',', ' '); ?> ₽</p>
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-small">Подробнее</a>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <!-- Форма обратной связи (только для авторизованных) -->
        <?php if(isset($_SESSION['user_id'])): ?>
        <section class="feedback">
            <h2>Обратная связь</h2>
            <form id="feedback-form">
                <div class="form-group">
                    <label for="name">Ваше имя:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Сообщение:</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn">Отправить</button>
            </form>
            <div id="feedback-message"></div>
        </section>
        <?php endif; ?>
    </main>

    <!-- Футер -->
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
                <div class="footer-section">
                    <h3>Часы работы</h3>
                    <p>Пн-Пт: 10:00 - 20:00</p>
                    <p>Сб-Вс: 11:00 - 19:00</p>
                </div>
                <div class="footer-section">
                    <h3>Мы в соцсетях</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Glamour Cosmetics. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Модальное окно списка покупок -->
    <div id="wishlist-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Мой список покупок</h2>
            <div id="wishlist-items"></div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>