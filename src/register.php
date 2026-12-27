<?php
require 'auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '') {
        $message = 'Entrez votre nom complet.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Entrez une adresse e-mail valide.';
    } elseif (strlen($password) < 8) {
        $message = 'Le mot de passe doit contenir au moins 8 caractères.';
    } else {
        $query = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $query->execute([$email]);

        if ($query->fetch()) {
            $message = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $query = $pdo->prepare(
                'INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)'
            );
            $query->execute([$name, $email, $passwordHash]);
            header('Location: login.php');
            exit;
        }
    }
}

$title = 'Créer un compte';
require 'header.php';
?>

<div class="mx-auto grid min-h-[70vh] max-w-5xl overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200 md:grid-cols-2">
    <section class="flex flex-col justify-between bg-emerald-700 p-8 text-white md:p-10">
        <a class="text-xl font-bold" href="login.php">Money Tracker</a>
        <div class="my-10">
            <p class="text-sm font-semibold uppercase tracking-widest text-emerald-200">Un bon départ</p>
            <h2 class="mt-3 text-3xl font-bold leading-tight">Construisez une meilleure relation avec votre argent.</h2>
            <p class="mt-4 text-emerald-100">Organisez vos opérations et comprenez vos habitudes financières.</p>
        </div>
        <p class="text-sm text-emerald-100">Simple · Clair · Personnel</p>
    </section>

    <section class="p-8 md:p-10">
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Rejoignez-nous</p>
        <h1 class="mt-2 text-3xl font-bold">Créer un compte</h1>
        <p class="mt-2 text-slate-500">Quelques informations et votre espace est prêt.</p>

        <?php if ($message !== ''): ?>
            <p class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3 text-red-700"><?= e($message) ?></p>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <div>
                <label for="name" class="mb-1 block text-sm font-medium">Nom complet</label>
                <input id="name" name="name" placeholder="Votre nom" required class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">
            </div>
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Adresse e-mail</label>
                <input id="email" type="email" name="email" placeholder="nom@exemple.com" required class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                <input id="password" type="password" name="password" minlength="8" required class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">
            </div>
            <button class="w-full rounded-lg bg-emerald-700 px-4 py-3 font-semibold text-white hover:bg-emerald-800">Créer mon compte →</button>
        </form>
        <p class="mt-6 text-center text-slate-600">Vous avez déjà un compte ? <a class="font-semibold text-emerald-700 hover:underline" href="login.php">Se connecter</a></p>
    </section>
</div>

</main>
</body>
</html>
