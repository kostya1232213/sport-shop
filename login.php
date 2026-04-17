<?php
// login.php - СТРАНИЦА ВХОДА
require_once 'config.php';

// ЕСЛИ ПОЛЬЗОВАТЕЛЬ УЖЕ ВОШЁЛ - ПЕРЕБРАСЫВАЕМ
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

// ОБРАБОТКА ФОРМЫ ВХОДА
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        // ИЩЕМ ПОЛЬЗОВАТЕЛЯ ПО ЛОГИНУ ИЛИ EMAIL
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // ПРОВЕРЯЕМ ПАРОЛЬ
        if ($user && password_verify($password, $user['password'])) {
            // ВХОД ВЫПОЛНЕН - СОХРАНЯЕМ ДАННЫЕ В СЕССИЮ
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_role'] = $user['role'];
            
            // ПЕРЕБРАСЫВАЕМ НА ГЛАВНУЮ
            header('Location: index.php');
            exit;
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - PowerFuel</title>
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
        <div class="cart-link">
            <a href="cart.php">Корзина (<span id="cart-count"><?= $cart_count ?></span>)</a>
        </div>
        <div class="auth-links">
            <a href="login.php">Вход</a> | <a href="register.php">Регистрация</a>
        </div>
    </div>
</header>

<div class="auth-page">
    <div class="container">
        <div class="auth-box">
            <h2>Вход в личный кабинет</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?= h($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Логин или Email <span class="required">*</span></label>
                    <input type="text" name="login" value="<?= h($_POST['login'] ?? '') ?>" placeholder="Введите логин или email">
                </div>
                
                <div class="form-group">
                    <label>Пароль <span class="required">*</span></label>
                    <input type="password" name="password" placeholder="Введите пароль">
                </div>
                
                <button type="submit" class="btn-submit">Войти</button>
            </form>
            
            <div class="auth-link">
                Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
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