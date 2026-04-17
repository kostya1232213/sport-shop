<?php
// config.php - ПОДКЛЮЧЕНИЕ К БАЗЕ ДАННЫХ
// Этот файл нужно подключать на КАЖДОЙ странице

// 1. ЗАПУСКАЕМ СЕССИЮ
// Сессия нужна для:
// - запоминать, что пользователь вошёл
// - хранить корзину
session_start();

// 2. НАСТРОЙКИ ПОДКЛЮЧЕНИЯ К БД
// В XAMPP стандартные настройки:
$host = 'localhost';      // сервер (локальный)
$dbname = 'sport_nutrition'; // имя твоей базы
$username = 'root';       // пользователь (стандартный)
$password = '';           // пароль (пустой в XAMPP)

// 3. ПОДКЛЮЧАЕМСЯ К БД
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Включаем режим ошибок (чтобы видеть, если что-то пошло не так)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Если ошибка - показываем и останавливаем сайт
    die("Ошибка подключения: " . $e->getMessage());
}

// 4. ФУНКЦИЯ ДЛЯ БЕЗОПАСНОГО ВЫВОДА
// Защита от XSS-атак (когда злоумышленник вставляет код)
function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// 5. КОРЗИНА В СЕССИИ
// Если корзина пустая - создаём пустой массив
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 6. СЧЁТЧИК ТОВАРОВ В КОРЗИНЕ
// Нужен для отображения цифры у иконки корзины
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}
?>