
<?php
require 'auth.php';
$message = '';
 
if (isset($_POST['login'])) {
    $query = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $query->execute([trim($_POST['email'])]);
    $user = $query->fetch();
 
    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        header('Location: index.php');
        exit;
    }
    $message = 'Email ou mot de passe incorrect.';
}
$title = 'Connexion';
require 'header.php';
?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <label>Email <input type="email" name="email" required></label>
    <label>Mot de passe <input type="password" name="password" required></label>
    <button name="login">Se connecter</button>
</form>
<a href="register.php">Créer un compte</a>
</main>
</body>
</html>