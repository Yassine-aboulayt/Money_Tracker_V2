<?php
$title = $title ?? ($pageTitle ?? 'Money Tracker');
$activePage = $activePage ?? '';
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - Money Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<?php if (!empty($_SESSION['user_id'])): ?>
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <a href="index.php" class="text-xl font-bold text-emerald-700">Money Tracker</a>
            <nav class="flex flex-wrap items-center gap-2" aria-label="Navigation principale">
                <a class="rounded-lg px-3 py-2 text-sm font-medium <?= $activePage === 'dashboard' ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' ?>" href="index.php">Dashboard</a>
                <a class="rounded-lg px-3 py-2 text-sm font-medium <?= $activePage === 'income' ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' ?>" href="transactions.php?type=income">Revenus</a>
                <a class="rounded-lg px-3 py-2 text-sm font-medium <?= $activePage === 'expense' ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' ?>" href="transactions.php?type=expense">Dépenses</a>
                <a class="rounded-lg px-3 py-2 text-sm font-medium <?= $activePage === 'categories' ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' ?>" href="categories.php">Catégories</a>
                <form method="post" action="logout.php">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Déconnexion</button>
                </form>
            </nav>
        </div>
    </header>
<?php endif; ?>

<main class="mx-auto max-w-7xl space-y-6 px-5 py-8">
