<?php
// Подключаем базу данных по пути из ваших файлов
include("../settings/connect_datebase.php");

// Выбираем всех пользователей
$query = $mysqli->query("SELECT * FROM `users` text");

$users_list = [];

// Считываем все строки в массив
while ($row = $query->fetch_assoc()) {
    $users_list[] = $row;
}

// Выводим чистый массив
header('Content-Type: text/plain; charset=utf-8');
print_r($users_list);
?>