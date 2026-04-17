<?php
// contacts.php - СТРАНИЦА КОНТАКТОВ
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - PowerFuel</title>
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

<div class="contacts-page">
    <div class="container">
        <h1>Контакты</h1>
        
        <div class="contacts-grid">
            <div class="contacts-info">
                <div class="contact-block">
                    <h3>Наш адрес</h3>
                    <p>г. Москва, ул. Спортивная, д. 15</p>
                    <p>БЦ "Спорт Плаза", офис 305</p>
                </div>
                
                <div class="contact-block">
                    <h3>Телефоны</h3>
                    <p>+7 (800) 123-45-67 (бесплатный)</p>
                    <p>+7 (495) 987-65-43</p>
                </div>
                
                <div class="contact-block">
                    <h3>Email</h3>
                    <p>info@powerfuel.ru</p>
                    <p>sales@powerfuel.ru (отдел продаж)</p>
                </div>
                
                <div class="contact-block">
                    <h3>Режим работы</h3>
                    <p>Пн-Пт: 09:00 - 20:00</p>
                    <p>Сб-Вс: 10:00 - 18:00</p>
                </div>
                
                <div class="contact-block">
                    <h3>Социальные сети</h3>
                    <div class="social-links">
                        <a href="#">Telegram</a>
                        <a href="#">VK</a>
                        <a href="#">Instagram</a>
                    </div>
                </div>
            </div>
            
            <!-- ФОРМА ОБРАТНОЙ СВЯЗИ -->
<div class="contact-form">
    <h3>Написать нам</h3>
    
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'sent'): ?>
        <div class="alert alert-success" id="success-message">
            <strong>✓ Сообщение отправлено!</strong><br>
            Спасибо за обращение. Наш менеджер ответит вам в ближайшее время.
        </div>
    <?php endif; ?>
    
    <form id="feedback-form" method="POST" action="send_feedback.php">
        <div class="form-group">
            <label>Ваше имя <span class="required">*</span></label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Ваш Email <span class="required">*</span></label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Тема <span class="required">*</span></label>
            <select name="subject" required>
                <option value="">-- Выберите тему --</option>
                <option value="question">Вопрос о товаре</option>
                <option value="order">Вопрос о заказе</option>
                <option value="cooperation">Сотрудничество</option>
                <option value="other">Другое</option>
            </select>
        </div>
        <div class="form-group">
            <label>Сообщение <span class="required">*</span></label>
            <textarea name="message" rows="5" required placeholder="Опишите ваш вопрос..."></textarea>
        </div>
        <button type="submit" class="btn-submit">Отправить сообщение</button>
    </form>
</div>
        
        <!-- КАРТА -->
        <div class="map-block">
            <h3>Мы на карте</h3>
            <div class="map-placeholder">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=37.617698,55.755864&z=12" width="100%" height="400" frameborder="0"></iframe>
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