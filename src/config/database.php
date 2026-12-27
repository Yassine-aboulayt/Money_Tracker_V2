<?php
$host = getenv('DB_HOST') ?: 'db';
$database = getenv('DB_DATABASE') ?: 'money_tracker';
$username = getenv('DB_USERNAME') ?: 'money_user';
$password = getenv('DB_PASSWORD') ?: 'tracker_local_2026';
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    exit('Connexion MySQL impossible. Vérifiez Docker et les paramètres de la base.');
}
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
