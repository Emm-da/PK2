<?php
require_once 'config/database.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Валидация
    if(empty($username) || empty($email) || empty($password)) {
        $error = 'Все поля обязательны для заполнения';
    } elseif($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } elseif(strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    } else {
        // Проверка существующего пользователя
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if($stmt->rowCount() > 0) {
            $error = 'Пользователь с таким именем или email уже существует';
        } else {
            // Создание пользователя
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            
            if($stmt->execute([$username, $email, $hashed_password])) {
                $success = 'Регистрация успешна! <a href="login.php">Войдите в аккаунт</a>';
            } else {
                $error = 'Ошибка при регистрации';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Glamour Cosmetics</title>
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
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="auth-form">
            <h2>Регистрация</h2>
            
            <?php if($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
            <div class="success-message"><?php echo $success; ?></div>
            <?php else: ?>
            
            <form method="POST" action="register.php">
                <div class="form-group">
                    <label for="username">Имя пользователя:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Подтвердите пароль:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn">Зарегистрироваться</button>
            </form>
            
            <p>Уже есть аккаунт? <a href="login.php">Войдите</a></p>
            <?php endif; ?>
        </div>
    </main>
<script>
// Быстрое исправление - очистка автозаполнения
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const form = document.querySelector('form[action="register.php"]');
        if (form) {
            form.setAttribute('autocomplete', 'off');
            
            // Создаем скрытые поля для обмана браузера
            const fakeUsername = document.createElement('input');
            fakeUsername.type = 'text';
            fakeUsername.name = 'fake_username';
            fakeUsername.style.display = 'none';
            fakeUsername.autocomplete = 'username';
            
            const fakePassword = document.createElement('input');
            fakePassword.type = 'password';
            fakePassword.name = 'fake_password';
            fakePassword.style.display = 'none';
            fakePassword.autocomplete = 'current-password';
            
            form.insertBefore(fakeUsername, form.firstChild);
            form.insertBefore(fakePassword, form.firstChild);
        }
    }, 100);
});
</script>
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
</body>
</html>