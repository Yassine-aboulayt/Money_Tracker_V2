<?php
require 'auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $query = $pdo->prepare('SELECT id, password FROM users WHERE email = ?');
    $query->execute([$email]);
    $user = $query->fetch();

    if ($user && password_verify($password, $user['password'])) {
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

<div class="mx-auto grid min-h-[70vh] max-w-5xl overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200 md:grid-cols-2">
    <section class="flex flex-col justify-between bg-emerald-700 p-8 text-white md:p-10">
        <a class="text-xl font-bold" href="login.php">Money Tracker</a>
        <div class="my-10">
            <p class="text-sm font-semibold uppercase tracking-widest text-emerald-200">Prenez le contrôle</p>
            <h2 class="mt-3 text-3xl font-bold leading-tight">Vos finances, plus claires chaque jour.</h2>
            <p class="mt-4 text-emerald-100">Suivez vos revenus et gardez un œil sur vos dépenses.</p>
        </div>
        <p class="text-sm text-emerald-100">Simple · Clair · Sécurisé</p>
    </section>

    <section class="p-8 md:p-10">
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Content de vous revoir</p>
        <h1 class="mt-2 text-3xl font-bold">Connexion</h1>
        <p class="mt-2 text-slate-500">Connectez-vous pour retrouver votre espace.</p>

        <?php if ($message !== ''): ?>
            <p class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3 text-red-700"><?= e($message) ?></p>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                <input id="email" type="email" name="email" placeholder="nom@exemple.com" required class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                <input id="password" type="password" name="password" placeholder="Votre mot de passe" required class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">
            </div>
            <button class="w-full rounded-lg bg-emerald-700 px-4 py-3 font-semibold text-white hover:bg-emerald-800">Se connecter →</button>
        </form>
        <p class="mt-6 text-center text-slate-600">Pas encore de compte ? <a class="font-semibold text-emerald-700 hover:underline" href="register.php">Créer un compte</a></p>
    </section>
</div>

</main>
</body>
</html>
