<?php
// register.php - СТРАНИЦА РЕГИСТРАЦИИ
require_once 'config.php';

// ЕСЛИ ПОЛЬЗОВАТЕЛЬ УЖЕ ВОШЁЛ - ПЕРЕБРАСЫВАЕМ НА ГЛАВНУЮ
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// ОБРАБОТКА ФОРМЫ РЕГИСТРАЦИИ
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // ПОЛУЧАЕМ ДАННЫЕ ИЗ ФОРМЫ
    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $patronymic = trim($_POST['patronymic'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_repeat = $_POST['password_repeat'] ?? '';
    $rules = isset($_POST['rules']) ? true : false;
    
    // ВАЛИДАЦИЯ ПОЛЕЙ (по требованиям ТЗ)
    
    // Проверка имени (кириллица, пробел, тире)
    if (empty($name)) {
        $error = 'Поле "Имя" обязательно для заполнения';
    } elseif (!preg_match('/^[а-яА-ЯёЁ\s\-]+$/u', $name)) {
        $error = 'Имя может содержать только буквы, пробел и тире';
    }
    // Проверка фамилии
    elseif (empty($surname)) {
        $error = 'Поле "Фамилия" обязательно для заполнения';
    } elseif (!preg_match('/^[а-яА-ЯёЁ\s\-]+$/u', $surname)) {
        $error = 'Фамилия может содержать только буквы, пробел и тире';
    }
    // Проверка отчества (необязательное, но если заполнено - проверяем)
    elseif (!empty($patronymic) && !preg_match('/^[а-яА-ЯёЁ\s\-]+$/u', $patronymic)) {
        $error = 'Отчество может содержать только буквы, пробел и тире';
    }
    // Проверка логина (латиница, цифры, тире)
    elseif (empty($login)) {
        $error = 'Поле "Логин" обязательно для заполнения';
    } elseif (!preg_match('/^[a-zA-Z0-9\-]+$/', $login)) {
        $error = 'Логин может содержать только латиницу, цифры и тире';
    }
    // Проверка email
    elseif (empty($email)) {
        $error = 'Поле "Email" обязательно для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email адрес';
    }
    // Проверка пароля (не менее 6 символов)
    elseif (empty($password)) {
        $error = 'Поле "Пароль" обязательно для заполнения';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать не менее 6 символов';
    }
    // Проверка совпадения паролей
    elseif ($password !== $password_repeat) {
        $error = 'Пароли не совпадают';
    }
    // Проверка согласия с правилами
    elseif (!$rules) {
        $error = 'Необходимо согласиться с правилами регистрации';
    }
    
    // ЕСЛИ ОШИБОК НЕТ - ПРОВЕРЯЕМ УНИКАЛЬНОСТЬ ЛОГИНА И EMAIL
    if (empty($error)) {
        // Проверяем логин
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким логином уже существует';
        }
        // Проверяем email
        else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Пользователь с таким email уже существует';
            }
        }
    }
    
    // ЕСЛИ ВСЁ ХОРОШО - СОЗДАЁМ ПОЛЬЗОВАТЕЛЯ
    if (empty($error)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (name, surname, patronymic, login, email, password, role) 
            VALUES (?, ?, ?, ?, ?, ?, 'client')
        ");
        
        if ($stmt->execute([$name, $surname, $patronymic, $login, $email, $hashed_password])) {
            $success = 'Регистрация успешно завершена! Теперь вы можете войти.';
            // Очищаем форму
            $_POST = [];
        } else {
            $error = 'Ошибка при регистрации. Попробуйте позже.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - PowerFuel</title>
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
            <h2>Регистрация</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?= h($error) ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?= h($success) ?></div>
            <?php endif; ?>
            
            <form id="register-form" method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label>Имя <span class="required">*</span></label>
                        <input type="text" name="name" value="<?= h($_POST['name'] ?? '') ?>" placeholder="Иван">
                        <small>Только буквы, пробел и тире</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Фамилия <span class="required">*</span></label>
                        <input type="text" name="surname" value="<?= h($_POST['surname'] ?? '') ?>" placeholder="Иванов">
                        <small>Только буквы, пробел и тире</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Отчество</label>
                    <input type="text" name="patronymic" value="<?= h($_POST['patronymic'] ?? '') ?>" placeholder="Иванович">
                    <small>Необязательное поле</small>
                </div>
                
                <div class="form-group">
                    <label>Логин <span class="required">*</span></label>
                    <input type="text" name="login" value="<?= h($_POST['login'] ?? '') ?>" placeholder="ivan123">
                    <small>Только латиница, цифры и тире</small>
                </div>
                
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>" placeholder="ivan@example.com">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Пароль <span class="required">*</span></label>
                        <input type="password" name="password" id="password" placeholder="Не менее 6 символов">
                    </div>
                    
                    <div class="form-group">
                        <label>Повторите пароль <span class="required">*</span></label>
                        <input type="password" name="password_repeat" id="password_repeat" placeholder="Введите пароль ещё раз">
                    </div>
                </div>
                
                <div class="form-group checkbox">
                    <label>
                        <input type="checkbox" name="rules" value="1" <?= isset($_POST['rules']) ? 'checked' : '' ?>>
                        Я согласен с <a href="#">правилами регистрации</a> <span class="required">*</span>
                    </label>
                </div>
                
                <button type="submit" class="btn-submit">Зарегистрироваться</button>
            </form>
            
            <div class="auth-link">
                Уже есть аккаунт? <a href="login.php">Войти</a>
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