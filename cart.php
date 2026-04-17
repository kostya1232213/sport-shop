<?php
// cart.php - СТРАНИЦА КОРЗИНЫ
require_once 'config.php';

// ПРОВЕРЯЕМ, АВТОРИЗОВАН ЛИ ПОЛЬЗОВАТЕЛЬ
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// ОБРАБОТКА ДЕЙСТВИЙ С КОРЗИНОЙ

// 1. ИЗМЕНЕНИЕ КОЛИЧЕСТВА ТОВАРА
if (isset($_POST['update_quantity'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    }
    header('Location: cart.php');
    exit;
}

// 2. УДАЛЕНИЕ ТОВАРА ИЗ КОРЗИНЫ
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header('Location: cart.php');
    exit;
}

// 3. ОФОРМЛЕНИЕ ЗАКАЗА
if (isset($_POST['checkout'])) {
    $password = $_POST['password'] ?? '';
    
    // ПРОВЕРЯЕМ ПАРОЛЬ ПОЛЬЗОВАТЕЛЯ
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (password_verify($password, $user['password'])) {
        // ПАРОЛЬ ВЕРНЫЙ - СОЗДАЁМ ЗАКАЗ
        
        // Вычисляем общую сумму
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // СОЗДАЁМ ЗАКАЗ В БД
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'new')");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $order_id = $pdo->lastInsertId();
        
        // ДОБАВЛЯЕМ ТОВАРЫ В ЗАКАЗ
        foreach ($_SESSION['cart'] as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            
            // ОБНОВЛЯЕМ КОЛИЧЕСТВО НА СКЛАДЕ
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['id']]);
        }
        
        // ОЧИЩАЕМ КОРЗИНУ
        $_SESSION['cart'] = [];
        
        $success = 'Заказ успешно оформлен! Номер заказа: ' . $order_id;
    } else {
        $error = 'Неверный пароль. Заказ не оформлен.';
    }
}

// ПОЛУЧАЕМ ДАННЫЕ ТОВАРОВ ДЛЯ ОТОБРАЖЕНИЯ В КОРЗИНЕ
$cart_items = [];
$total = 0;

foreach ($_SESSION['cart'] as $product_id => $item) {
    // Получаем актуальную информацию о товаре из БД
    $stmt = $pdo->prepare("SELECT name, sku, stock, price FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        $cart_items[] = [
            'id' => $product_id,
            'name' => $product['name'],
            'sku' => $product['sku'],
            'price' => $item['price'],
            'quantity' => $item['quantity'],
            'stock' => $product['stock'],
            'subtotal' => $item['price'] * $item['quantity']
        ];
        $total += $item['price'] * $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина - PowerFuel</title>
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
            <a href="#">О компании</a>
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

<div class="cart-page">
    <div class="container">
        <h1>Корзина</h1>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?= h($success) ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?= h($error) ?></div>
        <?php endif; ?>
        
        <?php if(empty($cart_items)): ?>
            <!-- ПУСТАЯ КОРЗИНА -->
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Ваша корзина пуста</h2>
                <p>Добавьте товары в корзину, чтобы оформить заказ</p>
                <a href="catalog.php" class="btn">Перейти в каталог</a>
            </div>
        <?php else: ?>
            <!-- ТАБЛИЦА С ТОВАРАМИ -->
            <form method="POST" action="">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td class="cart-product">
                                <div class="cart-product-name"><?= h($item['name']) ?></div>
                                <div class="cart-product-sku">Артикул: <?= h($item['sku']) ?></div>
                            </td>
                            <td class="cart-price"><?= number_format($item['price'], 0, ',', ' ') ?> ₽</td>
                            <td class="cart-quantity">
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] + $item['quantity'] ?>" class="quantity-input">
                                    <button type="submit" name="update_quantity" class="update-btn">Обновить</button>
                                </form>
                            </td>
                            <td class="cart-subtotal"><?= number_format($item['subtotal'], 0, ',', ' ') ?> ₽</td>
                            <td class="cart-remove">
                                <a href="?remove=<?= $item['id'] ?>" class="remove-btn" onclick="return confirm('Удалить товар из корзины?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="cart-total">
                            <td colspan="3" class="text-right">Итого:</td>
                            <td colspan="2"><strong><?= number_format($total, 0, ',', ' ') ?> ₽</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </form>
            
            <!-- ФОРМА ОФОРМЛЕНИЯ ЗАКАЗА -->
            <div class="checkout-form">
                <h3>Оформление заказа</h3>
                <form method="POST" action="" id="checkout-form">
                    <div class="form-group">
                        <label>Введите пароль для подтверждения заказа</label>
                        <input type="password" name="password" id="checkout-password" required placeholder="Ваш пароль">
                        <small>Для безопасности введите ваш пароль</small>
                    </div>
                    <button type="submit" name="checkout" class="btn-checkout">Сформировать заказ</button>
                </form>
            </div>
        <?php endif; ?>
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