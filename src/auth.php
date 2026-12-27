<?php
session_start();
require_once __DIR__ . '/config/database.php';
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenFromForm = $_POST['csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $tokenFromForm)) {
        exit('Formulaire expiré. Rechargez la page et réessayez.');
    }
}
function requireLogin()
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}
?>
