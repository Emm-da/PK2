<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас - Glamour Cosmetics</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Дополнительные стили для страницы "О нас" */
        .about-hero {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1596462502278-27bfdc403348') center/cover;
            color: white;
            padding: 80px 0;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
        }
        
        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
        }
        
        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .about-hero p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            opacity: 0.95;
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin: 60px 0;
            align-items: start;
        }
        
        .about-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            height: 500px;
        }
        
        .about-image:hover {
            transform: translateY(-10px);
        }
        
        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .about-text h2 {
            color: #667eea;
            font-size: 2rem;
            margin: 30px 0 15px;
            position: relative;
            padding-bottom: 10px;
            text-align: left;
        }
        
        .about-text h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .about-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
            text-align: left;
        }
        
        /* Секция ценностей - теперь по центру */
        .values-section {
            text-align: center;
            margin: 80px 0;
            width: 100%;
            grid-column: 1 / -1; /* Растягиваем на все колонки */
        }
        
        .values-section h2 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
        }
        
        .values-section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .value-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .value-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .value-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .value-card h3 {
            color: #333;
            font-size: 1.4rem;
            margin: 15px 0 10px;
        }
        
        .value-card p {
            color: #666;
            line-height: 1.6;
            font-size: 1rem;
        }
        
        .team-showcase {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 60px;
            border-radius: 15px;
            margin: 60px 0;
            text-align: center;
        }
        
        .team-showcase h2 {
            color: #667eea;
            margin-bottom: 40px;
            font-size: 2.2rem;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .team-member {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            text-align: center;
        }
        
        .team-member:hover {
            transform: translateY(-10px);
        }
        
        .team-member i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .team-member h4 {
            color: #333;
            margin: 15px 0 10px;
            font-size: 1.3rem;
        }
        
        .team-member p {
            color: #666;
            font-size: 0.95rem;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin: 60px 0;
            text-align: center;
        }
        
        .stat-item {
            background: white;
            padding: 40px 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .stat-item h3 {
            font-size: 3.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 10px 0;
        }
        
        .stat-item p {
            color: #666;
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .mission-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            border-radius: 15px;
            margin: 60px 0;
            position: relative;
            overflow: hidden;
        }
        
        .mission-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            right: -50%;
            bottom: -50%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.3;
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .mission-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .mission-icon {
            font-size: 4rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .mission-text {
            font-size: 1.4rem;
            line-height: 1.8;
            font-style: italic;
            opacity: 0.95;
        }
        
        .cta-section {
            text-align: center;
            padding: 60px 0;
            background: #f8f9fa;
            border-radius: 15px;
            margin-top: 60px;
        }
        
        .cta-section h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            color: #666;
            max-width: 600px;
            margin: 0 auto 30px;
            font-size: 1.1rem;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        @media (max-width: 992px) {
            .about-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .about-hero h1 {
                font-size: 2.8rem;
            }
            
            .about-image {
                height: 400px;
            }
            
            .team-showcase {
                padding: 40px 20px;
            }
            
            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .about-hero {
                padding: 60px 20px;
            }
            
            .about-hero h1 {
                font-size: 2.2rem;
            }
            
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .stat-item h3 {
                font-size: 2.8rem;
            }
            
            .values-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .cta-buttons .btn {
                width: 100%;
                max-width: 300px;
            }
        }
        
        @media (max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
            }
            
            .team-grid {
                grid-template-columns: 1fr;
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
                    <li><a href="shop.php"><i class="fas fa-shopping-bag"></i> Магазин</a></li>
                    <li><a href="about.php" class="active"><i class="fas fa-info-circle"></i> О нас</a></li>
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
        <!-- Герой-секция -->
        <section class="about-hero">
            <h1>О компании Glamour Cosmetics</h1>
            <p>Мы создаем красоту, которая начинается изнутри и отражается снаружи</p>
        </section>

        <!-- Основной контент -->
        <section class="about">
            <div class="about-content">
                <div class="about-image">
                    <img src="https://cdn.nur.kz/images/1120/f1e55092bfb16fd1.jpeg" alt="Наш магазин">
                </div>
                
                <div class="about-text">
                    <h2>Наша история</h2>
                    <p>Основанный в 2018 году, Glamour Cosmetics начал свой путь как небольшой бутик в центре Москвы. Сегодня мы — динамично развивающаяся сеть магазинов премиальной косметики, представленная в трех крупнейших городах России.</p>
                    
                    <p>Наша философия проста: качественная косметика должна быть доступна каждой женщине, которая стремится подчеркнуть свою естественную красоту.</p>
                </div>
            </div>
            
            <!-- Секция ценностей - теперь по центру -->
            <div class="values-section">
                <h2>Наши ценности</h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3>Качество превыше всего</h3>
                        <p>Мы сотрудничаем только с проверенными производителями, которые разделяют наши стандарты качества и используют натуральные ингредиенты.</p>
                    </div>
                    
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h3>Доступность для всех</h3>
                        <p>Мы верим, что уход за собой должен быть привилегией каждого, а не роскошью для избранных. Поэтому предлагаем продукты разных ценовых категорий.</p>
                    </div>
                    
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Экологическая ответственность</h3>
                        <p>Более 60% нашего ассортимента — это продукты с эко-сертификацией и cruelty-free маркировкой. Мы заботимся о планете.</p>
                    </div>
                    
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3>Образовательный подход</h3>
                        <p>Наши эксперты регулярно проводят мастер-классы и консультации по уходу за кожей, помогая клиентам делать осознанный выбор.</p>
                    </div>
                </div>
            </div>
            
            <!-- Секция миссии -->
            <div class="mission-section">
                <div class="mission-content">
                    <div class="mission-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h2>Наша миссия</h2>
                    <p class="mission-text">"Мы стремимся помочь каждой женщине раскрыть свою уникальную красоту, предоставляя не просто косметику, а инструменты для самовыражения, уверенности и любви к себе. Мы верим, что настоящая красота — это гармония внутреннего состояния и внешнего образа."</p>
                </div>
            </div>
            
            <!-- Наша команда -->
            <div class="team-showcase">
                <h2>Наша команда экспертов</h2>
                <div class="team-grid">
                    <div class="team-member">
                        <i class="fas fa-user-md"></i>
                        <h4>Профессиональные косметологи</h4>
                        <p>Сертифицированные специалисты с многолетним опытом работы</p>
                    </div>
                    <div class="team-member">
                        <i class="fas fa-paint-brush"></i>
                        <h4>Опытные визажисты</h4>
                        <p>Авторы уникальных техник макияжа и подбора косметики</p>
                    </div>
                    <div class="team-member">
                        <i class="fas fa-graduation-cap"></i>
                        <h4>Консультанты-технологи</h4>
                        <p>Специалисты по составу и совместимости косметических средств</p>
                    </div>
                </div>
            </div>
            
            <!-- Статистика -->
            <div class="stats">
                <div class="stat-item">
                    <h3>5+</h3>
                    <p>Лет успешной работы на рынке</p>
                </div>
                <div class="stat-item">
                    <h3>1000+</h3>
                    <p>Довольных постоянных клиентов</p>
                </div>
                <div class="stat-item">
                    <h3>50+</h3>
                    <p>Премиальных брендов в ассортименте</p>
                </div>
                <div class="stat-item">
                    <h3>3</h3>
                    <p>Фирменных магазина в России</p>
                </div>
            </div>
        </section>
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
                <div class="footer-section">
                    <h3>Часы работы</h3>
                    <p>Пн-Пт: 10:00 - 20:00</p>
                    <p>Сб-Вс: 11:00 - 19:00</p>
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