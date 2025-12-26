<?php
// Определяем активную страницу
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Glamour Cosmetics'; ?></title>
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
                    <li><a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> Главная</a></li>
                    <li><a href="shop.php" class="<?php echo ($current_page == 'shop.php') ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-bag"></i> Магазин</a></li>
                    <li><a href="about.php" class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">
                        <i class="fas fa-info-circle"></i> О нас</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="#" class="wishlist-toggle"><i class="fas fa-heart"></i> Список покупок</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
                        <li class="user-welcome">Привет, <?php echo htmlspecialchars($_SESSION['username']); ?>!</li>
                    <?php else: ?>
                        <li><a href="login.php" class="<?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">
                            <i class="fas fa-sign-in-alt"></i> Войти</a></li>
                        <li><a href="register.php" class="<?php echo ($current_page == 'register.php') ? 'active' : ''; ?>">
                            <i class="fas fa-user-plus"></i> Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>