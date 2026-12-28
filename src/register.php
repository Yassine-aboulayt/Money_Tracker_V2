<?php
require 'auth.php';
$message = '';

if ($_POST) {
    $query = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $query->execute([$_POST['email']]);

    if (strlen($_POST['password']) < 8) {
        $message = 'Mot de passe : 8 caractères minimum.';
    } elseif ($query->fetch()) {
        $message = 'Cet email est déjà utilisé.';
    } else {
        $query = $pdo->prepare('INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
        $query->execute([$_POST['name'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT)]);
        header('Location: login.php');
        exit;
    }
}

$title = 'Inscription';
require 'header.php';
?>
<form class="mb-4 flex flex-col gap-3 rounded-xl bg-white p-4 shadow" method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <input class="rounded-lg border border-slate-300 p-2" name="name" placeholder="Nom complet" required>
    <input class="rounded-lg border border-slate-300 p-2" type="email" name="email" placeholder="Email" required>
    <input class="rounded-lg border border-slate-300 p-2" type="password" name="password" placeholder="Mot de passe" minlength="8" required>
    <button class="cursor-pointer rounded-lg bg-emerald-700 p-2 text-white">S'inscrire</button>
</form>
<a class="text-emerald-700 underline" href="login.php">Se connecter</a>
</main>
</body>
</html>