<?php
// about.php - СТРАНИЦА О КОМПАНИИ
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О компании - PowerFuel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="container">
        <div class="logo">
            <h1>PowerFuel</h1>
        </div>
        <nav class="main-nav">
            <a href="index.php">Главная</a>
            <a href="catalog.php">Каталог</a>
            <a href="about.php">О компании</a>
            <a href="contacts.php">Контакты</a>
        </nav>
        <div class="cart-link">
            <a href="cart.php">Корзина (<span id="cart-count"><?= $cart_count ?></span>)</a>
        </div>
        <div class="auth-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span>Привет, <?= h($_SESSION['user_name']) ?></span>
                <a href="profile.php">Мои заказы</a>
                <a href="logout.php">Выйти</a>
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin/">Админка</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="about-page">
    <div class="container">
        <h1>О компании PowerFuel</h1>
        
        <!-- ЛЕВАЯ КОЛОНКА С ТЕКСТОМ -->
        <div class="about-content">
            <div class="about-text">
                <h2>Кто мы</h2>
                <p>PowerFuel - это интернет-магазин спортивного питания, основанный в 2024 году. Мы объединили профессионалов спорта и диетологии, чтобы предоставить вам лучшие продукты для достижения ваших целей.</p>
                
                <h2>Наша миссия</h2>
                <p>Сделать качественное спортивное питание доступным для каждого, кто стремится к здоровому образу жизни и спортивным достижениям.</p>
                
                <h2>Почему выбирают нас</h2>
                <ul>
                    <li>Только оригинальная продукция</li>
                    <li>Низкие цены</li>
                    <li>Быстрая доставка</li>
                    <li>Профессиональные консультации</li>
                </ul>
            </div>
            
            <!-- ПРАВАЯ КОЛОНКА СО СТАТИСТИКОЙ -->
            <div class="about-stats">
                <div class="stat-item">
                    <div class="stat-number">5000+</div>
                    <div class="stat-label">Довольных клиентов</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Товаров в каталоге</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Обратная связь</div>
                </div>
            </div>
        </div>
        
        <!-- ПРЕИМУЩЕСТВА (4 блока) -->
        <div class="about-advantages">
            <h3>Наши преимущества</h3>
            <div class="advantages-grid">
                <div class="advantage-item">
                    <div class="advantage-icon"></div>
                    <h4>Быстрая доставка</h4>
                    <p>Доставка по всей России от 1 до 7 дней</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon"></div>
                    <h4>Только оригинал</h4>
                    <p>100% сертифицированная продукция</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon"></div>
                    <h4>Удобная оплата</h4>
                    <p>Наличные, карты, безналичный расчёт</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon"></div>
                    <h4>Консультации</h4>
                    <p>Помощь в выборе спортивного питания</p>
                </div>
            </div>
        </div>
        
        <!-- ПАРТНЁРЫ -->
        <div class="about-partners">
            <h3>Наши партнёры</h3>
            <div class="partners-grid">
                <div class="partner-item">Optimum Nutrition</div>
                <div class="partner-item">BSN</div>
                <div class="partner-item">Dymatize</div>
                <div class="partner-item">Ultimate Nutrition</div>
                <div class="partner-item">SAN</div>
                <div class="partner-item">BioTech USA</div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <div class="footer-col">
            <h4>PowerFuel</h4>
            <p>Спортивное питание с 2024 года</p>
        </div>
        <div class="footer-col">
            <h4>Информация</h4>
            <a href="delivery.php">Оплата и доставка</a>
            <a href="contacts.php">Контакты</a>
        </div>
        <div class="footer-col">
            <h4>Контакты</h4>
            <p>8 (800) 123-45-67</p>
            <p>info@powerfuel.ru</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>