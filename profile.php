<?php
// profile.php - ЛИЧНЫЙ КАБИНЕТ / МОИ ЗАКАЗЫ
require_once 'config.php';

// ПРОВЕРЯЕМ, АВТОРИЗОВАН ЛИ ПОЛЬЗОВАТЕЛЬ
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// ОБЪЯВЛЯЕМ ПЕРЕМЕННЫЕ ДЛЯ СООБЩЕНИЙ
$success = '';
$error = '';

// ОБРАБОТКА УДАЛЕНИЯ ЗАКАЗА (только для новых заказов)
if (isset($_GET['cancel_order'])) {
    $order_id = (int)$_GET['cancel_order'];
    
    // Проверяем, что заказ принадлежит пользователю и имеет статус "new"
    $stmt = $pdo->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();
    
    if ($order && $order['status'] == 'new') {
        // Возвращаем товары на склад
        $stmt = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt->execute([$order_id]);
        $items = $stmt->fetchAll();
        
        foreach ($items as $item) {
            $stmt = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Удаляем заказ
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$order_id, $user_id]);
        
        $success = 'Заказ успешно отменён';
    } else {
        $error = 'Невозможно отменить этот заказ';
    }
}

// ПОЛУЧАЕМ СПИСОК ЗАКАЗОВ ПОЛЬЗОВАТЕЛЯ (от новых к старым)
$stmt = $pdo->prepare("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ПОЛУЧАЕМ ДАННЫЕ ПОЛЬЗОВАТЕЛЯ
$stmt = $pdo->prepare("SELECT name, surname, patronymic, login, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Функция для получения статуса заказа на русском
function getStatusText($status) {
    switch($status) {
        case 'new': return 'Новый';
        case 'confirmed': return 'Подтверждён';
        case 'canceled': return 'Отменён';
        default: return $status;
    }
}

function getStatusClass($status) {
    switch($status) {
        case 'new': return 'status-new';
        case 'confirmed': return 'status-confirmed';
        case 'canceled': return 'status-canceled';
        default: return '';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - PowerFuel</title>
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

<div class="profile-page">
    <div class="container">
        <h1>Личный кабинет</h1>
        
        <!-- ИНФОРМАЦИЯ О ПОЛЬЗОВАТЕЛЕ -->
        <div class="user-info">
            <h2>Мои данные</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">ФИО:</span>
                    <span class="info-value"><?= h($user['surname'] . ' ' . $user['name'] . ' ' . $user['patronymic']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Логин:</span>
                    <span class="info-value"><?= h($user['login']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?= h($user['email']) ?></span>
                </div>
            </div>
        </div>
        
        <!-- СПИСОК ЗАКАЗОВ -->
        <div class="user-orders">
            <h2>Мои заказы</h2>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?= h($success) ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?= h($error) ?></div>
            <?php endif; ?>
            
            <?php if(empty($orders)): ?>
                <div class="empty-orders">
                    <p>У вас пока нет заказов</p>
                    <a href="catalog.php" class="btn-small">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div class="order-number">
                                    Заказ №<?= $order['id'] ?>
                                </div>
                                <div class="order-date">
                                    от <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?>
                                </div>
                                <div class="order-status <?= getStatusClass($order['status']) ?>">
                                    <?= getStatusText($order['status']) ?>
                                </div>
                            </div>
                            
                            <div class="order-body">
                                <div class="order-info">
                                    <div class="order-items-count">
                                        Товаров: <?= $order['items_count'] ?> шт
                                    </div>
                                    <div class="order-total">
                                        Сумма: <strong><?= number_format($order['total_price'], 0, ',', ' ') ?> ₽</strong>
                                    </div>
                                </div>
                                
                                <?php if($order['status'] == 'canceled' && $order['cancel_reason']): ?>
                                    <div class="order-cancel-reason">
                                        Причина отмены: <?= h($order['cancel_reason']) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if($order['status'] == 'new'): ?>
                                    <div class="order-actions">
                                        <a href="?cancel_order=<?= $order['id'] ?>" 
                                           class="btn-cancel-order" 
                                           onclick="return confirm('Вы уверены, что хотите отменить заказ?')">
                                            Отменить заказ
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- СОСТАВ ЗАКАЗА (раскрывающийся блок) -->
                            <details class="order-details">
                                <summary>Состав заказа</summary>
                                <table class="order-items-table">
                                    <thead>
                                        <tr>
                                            <th>Товар</th>
                                            <th>Количество</th>
                                            <th>Цена</th>
                                            <th>Сумма</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $pdo->prepare("
                                            SELECT oi.*, p.name 
                                            FROM order_items oi 
                                            JOIN products p ON oi.product_id = p.id 
                                            WHERE oi.order_id = ?
                                        ");
                                        $stmt->execute([$order['id']]);
                                        $items = $stmt->fetchAll();
                                        
                                        foreach($items as $item):
                                        ?>
                                        <tr>
                                            <td><?= h($item['name']) ?></td>
                                            <td><?= $item['quantity'] ?> шт</td>
                                            <td><?= number_format($item['price'], 0, ',', ' ') ?> ₽</td>
                                            <td><?= number_format($item['price'] * $item['quantity'], 0, ',', ' ') ?> ₽</td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </details>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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