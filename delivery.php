<?php
// delivery.php - ОПЛАТА И ДОСТАВКА
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оплата и доставка - PowerFuel</title>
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

<div class="delivery-page">
    <div class="container">
        <h1>Оплата и доставка</h1>
        
        <div class="delivery-section">
            <h2>Способы доставки</h2>
            
            <div class="delivery-method">
                <h3>Курьерская доставка по Москве</h3>
                <p>Стоимость: 300 рублей</p>
                <p>Срок: 1-2 дня</p>
                <p>Бесплатная доставка при заказе от 3000 рублей</p>
            </div>
            
            <div class="delivery-method">
                <h3>Доставка по России</h3>
                <p>Стоимость: от 500 рублей (зависит от региона)</p>
                <p>Срок: 3-7 дней</p>
                <p>Отправка через СДЭК, Почту России, Boxberry</p>
            </div>
            
            <div class="delivery-method">
                <h3>Самовывоз</h3>
                <p>Адрес: г. Москва, ул. Спортивная, д. 15</p>
                <p>Бесплатно</p>
                <p>Режим работы: Пн-Пт 09:00-20:00</p>
            </div>
        </div>
        
        <div class="payment-section">
            <h2>Способы оплаты</h2>
            
            <div class="payment-method">
                <h3>Банковской картой онлайн</h3>
                <p>Visa, MasterCard, МИР</p>
                <p>Безопасная оплата через защищённый шлюз</p>
            </div>
            
            <div class="payment-method">
                <h3>Наличными курьеру</h3>
                <p>При получении заказа</p>
            </div>
            
            <div class="payment-method">
                <h3>Безналичный расчёт</h3>
                <p>Для юридических лиц по счёту</p>
            </div>
        </div>
        
        <div class="guarantee-section">
            <h2>Условия гарантии</h2>
            <p>Мы гарантируем качество всей продукции. Все товары сертифицированы.</p>
            <ul>
                <li>Обмен и возврат товара в течение 14 дней</li>
                <li>Гарантия от производителя 12 месяцев</li>
                <li>Проверка товара при получении</li>
            </ul>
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
            <a href="#">Условия гарантии</a>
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