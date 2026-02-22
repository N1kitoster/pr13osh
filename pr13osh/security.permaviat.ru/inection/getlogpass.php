<?php

include("../settings/connect_datebase.php");

$query = $mysqli->query("SELECT * FROM `users` text");

$users_list = [];

while ($row = $query->fetch_assoc()) {
    $users_list[] = $row;
}

header('Content-Type: text/plain; charset=utf-8');
print_r($users_list);
?>