<?php
// send_feedback.php - ОБРАБОТЧИК ФОРМЫ ОБРАТНОЙ СВЯЗИ
session_start();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

// ВАЛИДАЦИЯ
if (empty($name)) {
    $errors[] = 'Введите ваше имя';
}
if (empty($email)) {
    $errors[] = 'Введите ваш email';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный email';
}
if (empty($subject)) {
    $errors[] = 'Выберите тему сообщения';
}
if (empty($message)) {
    $errors[] = 'Введите сообщение';
}

// ЕСЛИ ЕСТЬ ОШИБКИ - ПОКАЗЫВАЕМ ИХ
if (!empty($errors)) {
    echo '<div class="alert alert-error">';
    echo '<strong>Ошибка!</strong><br>';
    echo implode('<br>', $errors);
    echo '</div>';
    echo '<a href="contacts.php" class="btn-small">Вернуться назад</a>';
    exit;
}

// СОХРАНЯЕМ СООБЩЕНИЕ В ФАЙЛ (для истории)
$log_file = 'feedback_log.txt';
$log_entry = date('Y-m-d H:i:s') . " | От: $name ($email) | Тема: $subject | Сообщение: $message\n";
file_put_contents($log_file, $log_entry, FILE_APPEND);

// ОТПРАВКА НА ПОЧТУ (раскомментируй, когда настроишь почту)
/*
$to = 'info@powerfuel.ru';
$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";
$full_message = "Имя: $name\nEmail: $email\nТема: $subject\n\nСообщение:\n$message";
mail($to, "Сообщение с сайта: $subject", $full_message, $headers);
*/

// ПЕРЕНАПРАВЛЯЕМ НА СТРАНИЦУ КОНТАКТОВ С УВЕДОМЛЕНИЕМ
header('Location: contacts.php?msg=sent');
exit;
?>