<?php
$host = 'db';
$db = 'money_tracker';
$user = 'money_user';
$pass = getenv('DB_PASSWORD');
$port = 3306;

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);