<?php
// catalog.php - СТРАНИЦА КАТАЛОГА ТОВАРОВ
require_once 'config.php';

// ПОЛУЧАЕМ ID КАТЕГОРИИ ИЗ АДРЕСНОЙ СТРОКИ
// Например: catalog.php?category=1
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// ПОЛУЧАЕМ НОМЕР СТРАНИЦЫ ДЛЯ ПАГИНАЦИИ
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 9; // Товаров на одной странице
$offset = ($page - 1) * $per_page;

// СТРОИМ ЗАПРОС К БД (с учётом фильтра по категории)
if ($category_id > 0) {
    // Если выбрана категория - показываем товары только из неё
    $sql = "SELECT * FROM products WHERE category_id = $category_id";
    $count_sql = "SELECT COUNT(*) as total FROM products WHERE category_id = $category_id";
} else {
    // Если категория не выбрана - показываем ВСЕ товары
    $sql = "SELECT * FROM products";
    $count_sql = "SELECT COUNT(*) as total FROM products";
}

// ДОБАВЛЯЕМ ПАГИНАЦИЮ К ЗАПРОСУ
$sql .= " LIMIT $per_page OFFSET $offset";

// ВЫПОЛНЯЕМ ЗАПРОСЫ
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Считаем общее количество товаров (для пагинации)
$total_stmt = $pdo->query($count_sql);
$total = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total / $per_page);

// ПОЛУЧАЕМ ВСЕ КАТЕГОРИИ ДЛЯ МЕНЮ
$categories_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог спортивного питания - PowerFuel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ПОДКЛЮЧАЕМ ШАПКУ (она такая же как на главной) -->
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

<!-- ОСНОВНОЙ БЛОК КАТАЛОГА -->
<div class="catalog-page">
    <div class="container">
        <div class="catalog-layout">
            
            <!-- ЛЕВАЯ КОЛОНКА - МЕНЮ КАТЕГОРИЙ (ВТОРОЕ МЕНЮ ПО ТЗ) -->
            <aside class="catalog-sidebar">
                <h3>Категории</h3>
                <ul class="category-menu">
                    <li class="<?= $category_id == 0 ? 'active' : '' ?>">
                        <a href="catalog.php">Все товары</a>
                    </li>
                    <?php foreach($categories as $cat): ?>
                    <li class="<?= $category_id == $cat['id'] ? 'active' : '' ?>">
                        <a href="catalog.php?category=<?= $cat['id'] ?>">
                            <?= h($cat['name']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                
                <!-- ДОПОЛНИТЕЛЬНЫЙ ТЕКСТ В САЙДБАРЕ -->
                <div class="sidebar-text">
    <h4>Совет дня</h4>
    <?php
    // Массив советов
    $tips = [
        'Принимай протеин в течение 30 минут после тренировки для максимального восстановления!',
        'Пей достаточно воды - 2-3 литра в день для лучшего метаболизма.',
        'BCAA помогают сохранить мышцы во время сушки и снижения калорийности.',
        'Креатин увеличивает силу и выносливость. Принимай 5г в день.',
        'L-Карнитин лучше принимать за 30 минут до тренировки для жиросжигания.',
        'Не забывай про отдых - мышцы растут во время сна, а не на тренировке.',
        'Омега-3 полезна для сердца и суставов. Принимай курсами.',
        'Витамин D важен для иммунитета. В пасмурную погоду особенно актуален.',
        'Гейнер лучше принимать в дни тренировок для набора массы.',
        'Разнообразь вкусы протеина - это поможет не надоесть однообразию.'
    ];
    
    // Выбираем случайный совет
    $random_tip = $tips[array_rand($tips)];
    ?>
    <p><?= $random_tip ?></p>
</div>
            </aside>
            
            <!-- ПРАВАЯ КОЛОНКА - ТОВАРЫ -->
            <main class="catalog-content">
                <!-- ВЕРХНЯЯ ЧАСТЬ ТЕКСТА (над товарами) -->
                <div class="catalog-text-top">
                    <h2>Каталог спортивного питания</h2>
                    <p>В нашем магазине представлены только сертифицированные продукты от ведущих мировых производителей. Выберите нужную категорию слева, чтобы отфильтровать товары.</p>
                </div>
                
                <!-- СЕТКА ТОВАРОВ -->
                <div class="products-grid">
                    <?php if(count($products) == 0): ?>
                        <div class="empty-catalog">
                            <p> В этой категории пока нет товаров</p>
                            <a href="catalog.php" class="btn-small">Посмотреть все товары</a>
                        </div>
                    <?php else: ?>
                        <?php foreach($products as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if($product['image'] && file_exists('uploads/' . $product['image'])): ?>
                                    <img src="uploads/<?= h($product['image']) ?>" alt="<?= h($product['name']) ?>">
                                <?php else: ?>
                                    <div class="no-image"></div>
                                <?php endif; ?>
                            </div>
                            <div class="product-sku">Артикул: <?= h($product['sku']) ?></div>
                            <h3><?= h($product['name']) ?></h3>
                            <div class="product-short-desc"><?= h($product['short_desc']) ?></div>
                            <div class="price"><?= number_format($product['price'], 0, ',', ' ') ?> ₽</div>
                            <div class="stock <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                                <?= $product['stock'] > 0 ? 'В наличии: ' . $product['stock'] . ' шт' : 'Нет в наличии' ?>
                            </div>
                            
                            <!-- КНОПКА В КОРЗИНУ (появляется после авторизации) -->
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <button class="add-to-cart" data-id="<?= $product['id'] ?>" data-name="<?= h($product['name']) ?>" data-price="<?= $product['price'] ?>" data-stock="<?= $product['stock'] ?>">
                                     В корзину
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn-small">Войдите, чтобы купить</a>
                            <?php endif; ?>
                            
                            <a href="product.php?id=<?= $product['id'] ?>" class="details-link">Подробнее →</a>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- ПАГИНАЦИЯ (переключение страниц) -->
                <?php if($total_pages > 1): ?>
                <div class="pagination">
                    <?php if($page > 1): ?>
                        <a href="?category=<?= $category_id ?>&page=<?= $page-1 ?>">← Назад</a>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?category=<?= $category_id ?>&page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if($page < $total_pages): ?>
                        <a href="?category=<?= $category_id ?>&page=<?= $page+1 ?>">Вперёд →</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- НИЖНЯЯ ЧАСТЬ ТЕКСТА (под товарами) -->
                <div class="catalog-text-bottom">
                    <h3>Как выбрать спортивное питание?</h3>
                    <p>При выборе спортивного питания важно учитывать ваши цели: для набора массы подойдут гейнеры и протеины, для похудения - L-карнитин и термогеники, для восстановления - BCAA и аминокислоты. Наши консультанты помогут подобрать оптимальный вариант!</p>
                    <p>Все товары в нашем магазине имеют сертификаты качества и оригинальную упаковку. Мы гарантируем свежесть продукции и соблюдение условий хранения.</p>
                </div>
            </main>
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
            <p> 8 (800) 123-45-67</p>
            <p>✉ info@powerfuel.ru</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>