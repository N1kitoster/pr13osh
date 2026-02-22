<?php

include("../settings/connect_datebase.php");


$query = $mysqli->query("SELECT `id`, `login`, `password` FROM `users` ORDER BY `id` ASC");

echo "<h3>Список учетных данных пользователей:</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr><th>ID</th><th>Логин</th><th>Пароль</th></tr>";

while ($row = $query->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['login']) . "</td>";
    echo "<td>" . htmlspecialchars($row['password']) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<pre>";
$query->data_seek(0); 
$all_users = [];
while ($row = $query->fetch_assoc()) {
    $all_users[] = $row;
}
print_r($all_users);
echo "</pre>";
?>