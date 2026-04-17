<?php
// index.php - ГЛАВНАЯ СТРАНИЦА
// Подключаем настройки БД
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PowerFuel - Спортивное питание</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ШАПКА САЙТА (видна на всех страницах) -->
<header class="header">
    <div class="container">
        <div class="logo">
            <h1> PowerFuel</h1>
        </div>
        
        <nav class="main-nav">
    <a href="index.php">Главная</a>
    <a href="catalog.php">Каталог</a>
    <a href="about.php">О компании</a>
    <a href="contacts.php">Контакты</a>
</nav>
        
        <!-- КОРЗИНА СО СЧЁТЧИКОМ -->
        <div class="auth-links">
    <?php if(isset($_SESSION['user_id'])): ?>
        <span>Привет, <?= h($_SESSION['user_name']) ?></span>
        <a href="profile.php">Мои заказы</a>
        <a href="logout.php">Выйти</a>
        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="admin/" style="background: #ff5722; padding: 5px 12px; border-radius: 20px;">Админка</a>
        <?php endif; ?>
    <?php else: ?>
        <a href="login.php">Вход</a>
        <a href="register.php">Регистрация</a>
    <?php endif; ?>
</div>
    </div>
</header>

<!-- БАННЕР С РАЗМЫТЫМ ФОНОМ И АНИМИРОВАННЫМ ПЕРСОНАЖЕМ -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h2>Достигай целей с PowerFuel!</h2>
                <p>Спортивное питание напрямую от производителя</p>
                <a href="catalog.php" class="btn">В каталог →</a>
            </div>
            <div class="hero-animation">
                <div class="character"></div>
            </div>
        </div>
    </div>
</section>

<!-- ПОПУЛЯРНЫЕ ТОВАРЫ -->
<section class="featured">
    <div class="container">
        <h2>Популярные товары</h2>
        <div class="products-grid">
            <?php
            // ЗАПРОС К БД: получаем последние 4 товара
            $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Если товаров нет - показываем сообщение
            if (count($products) == 0):
            ?>
                <p>Товаров пока нет. Добавьте их через админ-панель.</p>
            <?php else: ?>
                <!-- Выводим каждый товар -->
                <?php foreach($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if($product['image'] && file_exists('uploads/' . $product['image'])): ?>
                            <img src="uploads/<?= h($product['image']) ?>" alt="<?= h($product['name']) ?>">
                        <?php else: ?>
                            <div class="no-image"> Нет фото</div>
                        <?php endif; ?>
                    </div>
                    <h3><?= h($product['name']) ?></h3>
                    <div class="sku">Артикул: <?= h($product['sku']) ?></div>
                    <div class="price"><?= number_format($product['price'], 0, ',', ' ') ?> ₽</div>
                    <div class="stock <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                        <?= $product['stock'] > 0 ? ' В наличии (' . $product['stock'] . ' шт)' : ' Нет в наличии' ?>
                    </div>
                    <a href="product.php?id=<?= $product['id'] ?>" class="btn-small">Подробнее</a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ТЕКСТОВОЕ НАПОЛНЕНИЕ (разбито на 2 части как в ТЗ) -->
<section class="seo-text">
    <div class="container">
        <h2>Спортивное питание для профессионалов и любителей</h2>
        <!-- ВЕРХНЯЯ ЧАСТЬ ТЕКСТА (над товарами) -->
        <div class="top-text">
            <p>Интернет-магазин PowerFuel предлагает широкий ассортимент качественного спортивного питания. У нас вы найдете протеины, гейнеры, аминокислоты, BCAA, креатин и многие другие добавки для достижения ваших спортивных целей.</p>
        </div>
        
        <!-- Товары уже выведены выше -->
        
        <!-- НИЖНЯЯ ЧАСТЬ ТЕКСТА (под товарами) -->
        <div class="bottom-text">
            <h3>Почему выбирают PowerFuel?</h3>
            <p>Мы сотрудничаем напрямую с производителями, поэтому гарантируем оригинальность продукции и низкие цены. Быстрая доставка по всей России, консультации профессиональных спортсменов, регулярные акции и скидки для постоянных клиентов.</p>
            <p>Заказывайте спортивное питание с доставкой на дом или в спортзал. PowerFuel - ваш путь к идеальной форме!</p>
        </div>
    </div>
</section>

<!-- ПОДВАЛ САЙТА -->
<footer class="footer">
    <div class="container">
        <div class="footer-col">
            <h4>PowerFuel</h4>
            <p>Спортивное питание с 2024 года</p>
        </div>
        <div class="footer-col">
            <h4>Информация</h4>
            <a href="#">Оплата и доставка</a>
            <a href="#">Условия гарантии</a>
            <a href="contacts.php">Контакты</a>
        </div>
        <div class="footer-col">
            <h4>Контакты</h4>
            <p> 8 (800) 123-45-67</p>
            <p>✉ info@powerfuel.ru</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>