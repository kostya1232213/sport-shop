<?php
// logout.php - ВЫХОД ИЗ СИСТЕМЫ
session_start();

// ОЧИЩАЕМ СЕССИЮ
$_SESSION = array();
session_destroy();

// ПЕРЕБРАСЫВАЕМ НА ГЛАВНУЮ
header('Location: index.php');
exit;
?>