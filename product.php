<?php
// product.php - КАРТОЧКА ТОВАРА (детальная страница)
require_once 'config.php';

// ПОЛУЧАЕМ ID ТОВАРА ИЗ АДРЕСНОЙ СТРОКИ
// Например: product.php?id=1
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ЕСЛИ ID НЕ ПЕРЕДАН - ОШИБКА
if ($product_id == 0) {
    header('HTTP/1.0 404 Not Found');
    echo 'Товар не найден';
    exit;
}

// ЗАПРАШИВАЕМ ТОВАР ИЗ БАЗЫ ДАННЫХ
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// ЕСЛИ ТОВАРА НЕТ В БАЗЕ
if (!$product) {
    header('HTTP/1.0 404 Not Found');
    echo 'Товар не найден';
    exit;
}

// ПОЛУЧАЕМ КАТЕГОРИЮ ТОВАРА (для хлебных крошек)
$category_name = '';
if ($product['category_id']) {
    $cat_stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $cat_stmt->execute([$product['category_id']]);
    $category = $cat_stmt->fetch(PDO::FETCH_ASSOC);
    $category_name = $category['name'];
}

// УСТАНАВЛИВАЕМ МЕТА-ТЕГИ ДЛЯ SEO (из карточки товара)
$page_title = !empty($product['meta_title']) ? $product['meta_title'] : $product['name'];
$page_description = !empty($product['meta_desc']) ? $product['meta_desc'] : $product['short_desc'];
$page_keywords = !empty($product['meta_keywords']) ? $product['meta_keywords'] : $product['name'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= h($page_description) ?>">
    <meta name="keywords" content="<?= h($page_keywords) ?>">
    <title><?= h($page_title) ?> - PowerFuel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ШАПКА САЙТА -->
<header class="header">
    <div class="container">
        <div class="logo">
            <h1>PowerFuel</h1>
        </div>
        <nav class="main-nav">
            <a href="index.php">Главная</a>
            <a href="catalog.php">Каталог</a>
            <a href="#">О компании</a>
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
            <a href="admin/" style="background: #ff5722; padding: 5px 12px; border-radius: 20px;">Админка</a>
        <?php endif; ?>
    <?php else: ?>
        <a href="login.php">Вход</a>
        <a href="register.php">Регистрация</a>
    <?php endif; ?>
</div>
    </div>
</header>

<!-- ОСНОВНОЙ БЛОК С ТОВАРОМ -->
<div class="product-page">
    <div class="container">
        
        <!-- ХЛЕБНЫЕ КРОШКИ (навигация) -->
        <div class="breadcrumbs">
            <a href="index.php">Главная</a> / 
            <a href="catalog.php">Каталог</a> / 
            <?php if($category_name): ?>
                <a href="catalog.php?category=<?= $product['category_id'] ?>"><?= h($category_name) ?></a> / 
            <?php endif; ?>
            <span><?= h($product['name']) ?></span>
        </div>
        
        <!-- ОСНОВНАЯ ИНФОРМАЦИЯ О ТОВАРЕ -->
        <div class="product-main">
            <!-- ЛЕВАЯ КОЛОНКА - ФОТО -->
            <div class="product-gallery">
                <?php if($product['image'] && file_exists('uploads/' . $product['image'])): ?>
                    <img src="uploads/<?= h($product['image']) ?>" alt="<?= h($product['name']) ?>" class="product-image-main">
                <?php else: ?>
                    <div class="no-image-large">Нет изображения</div>
                <?php endif; ?>
            </div>
            
            <!-- ПРАВАЯ КОЛОНКА - ХАРАКТЕРИСТИКИ -->
            <div class="product-info">
                <div class="product-sku">Артикул: <?= h($product['sku']) ?></div>
                <h1><?= h($product['name']) ?></h1>
                
                <!-- КРАТКОЕ ОПИСАНИЕ -->
                <div class="product-short-desc-full">
                    <?= nl2br(h($product['short_desc'])) ?>
                </div>
                
                <!-- ЦЕНА -->
                <div class="product-price">
                    <?= number_format($product['price'], 0, ',', ' ') ?> ₽
                </div>
                
                <!-- НАЛИЧИЕ -->
                <div class="product-stock <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                    <?php if($product['stock'] > 0): ?>
                        В наличии: <?= $product['stock'] ?> штук
                    <?php else: ?>
                        Нет в наличии
                    <?php endif; ?>
                </div>
                
                <!-- ВЫБОР ХАРАКТЕРИСТИК (по требованию ТЗ) -->
                <?php if($product['stock'] > 0): ?>
                <div class="product-properties">
                    <h3>Выберите характеристики:</h3>
                    
                    <div class="property-group">
                        <label>Вкус:</label>
                        <select id="product-flavor" class="property-select">
                            <option value="шоколад">Шоколад</option>
                            <option value="клубника">Клубника</option>
                            <option value="ваниль">Ваниль</option>
                        </select>
                    </div>
                    
                    <div class="property-group">
                        <label>Вес / Объем:</label>
                        <select id="product-weight" class="property-select">
                            <option value="500г">500 г - <?= number_format($product['price'] * 0.6, 0, ',', ' ') ?> ₽</option>
                            <option value="1000г" selected>1000 г - <?= number_format($product['price'], 0, ',', ' ') ?> ₽</option>
                            <option value="2000г">2000 г - <?= number_format($product['price'] * 1.8, 0, ',', ' ') ?> ₽</option>
                        </select>
                    </div>
                </div>
                
                <!-- КНОПКА ДОБАВЛЕНИЯ В КОРЗИНУ -->
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="add-to-cart-btn" 
                            data-id="<?= $product['id'] ?>" 
                            data-name="<?= h($product['name']) ?>" 
                            data-price="<?= $product['price'] ?>" 
                            data-stock="<?= $product['stock'] ?>">
                        Добавить в корзину
                    </button>
                <?php else: ?>
                    <a href="login.php" class="add-to-cart-btn login-required">Войдите, чтобы купить</a>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ДЕТАЛЬНОЕ ОПИСАНИЕ ТОВАРА -->
        <div class="product-detailed">
            <h2>Детальное описание</h2>
            <div class="detailed-content">
                <?= nl2br(h($product['full_desc'])) ?>
            </div>
        </div>
        
        <!-- КОМБИНАЦИИ И СВОЙСТВА ТОВАРА (по требованию ТЗ) -->
        <div class="product-combinations">
            <h3>Комбинации и свойства</h3>
            <ul>
                <li><strong>Состав:</strong> 100% сывороточный протеин</li>
                <li><strong>Спорт:</strong> Фитнес, Бодибилдинг, Кроссфит</li>
                <li><strong>Тип:</strong> Спортивное питание</li>
                <li><strong>Упаковка:</strong> Пластиковая банка</li>
                <li><strong>Срок годности:</strong> 24 месяца</li>
            </ul>
        </div>
        
        <!-- ПОХОЖИЕ ТОВАРЫ (рекомендации) -->
        <div class="related-products">
            <h3>Похожие товары</h3>
            <div class="products-grid">
                <?php
                // Выбираем товары из той же категории, кроме текущего
                $related_sql = "SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4";
                $related_stmt = $pdo->prepare($related_sql);
                $related_stmt->execute([$product['category_id'], $product_id]);
                $related_products = $related_stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($related_products as $rel):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if($rel['image'] && file_exists('uploads/' . $rel['image'])): ?>
                            <img src="uploads/<?= h($rel['image']) ?>" alt="<?= h($rel['name']) ?>">
                        <?php else: ?>
                            <div class="no-image">Нет фото</div>
                        <?php endif; ?>
                    </div>
                    <h3><?= h($rel['name']) ?></h3>
                    <div class="price"><?= number_format($rel['price'], 0, ',', ' ') ?> ₽</div>
                    <a href="product.php?id=<?= $rel['id'] ?>" class="btn-small">Подробнее</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
    </div>
</div>

<!-- ПОДВАЛ -->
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
            <a href="#">Контакты</a>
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