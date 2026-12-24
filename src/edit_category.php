<?php
require 'auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$categoryId = (int)($_GET['id'] ?? 0);
$message = '';

$query = $pdo->prepare(
    'SELECT id, name, type, description FROM categories WHERE id = ? AND users_id = ?'
);
$query->execute([$categoryId, $userId]);
$category = $query->fetch();

if (!$category) {
    http_response_code(404);
    exit('Catégorie introuvable.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = ($_POST['type'] ?? '') === 'income' ? 'income' : 'expense';

    if ($name === '') {
        $message = 'Entrez un nom de catégorie.';
    } else {
        $checkUse = $pdo->prepare(
            'SELECT id FROM transactions WHERE category_id = ? AND users_id = ?'
        );
        $checkUse->execute([$categoryId, $userId]);

        if ($category['type'] !== $type && $checkUse->fetch()) {
            $message = 'Le type ne peut pas changer car la catégorie est déjà utilisée.';
        } else {
            try {
                $update = $pdo->prepare(
                    'UPDATE categories SET name = ?, type = ?, description = ? WHERE id = ? AND users_id = ?'
                );
                $update->execute([$name, $type, $description, $categoryId, $userId]);
                header('Location: categories.php');
                exit;
            } catch (PDOException $error) {
                $message = 'Une catégorie de ce nom et de ce type existe déjà.';
            }
        }
    }
}

$title = 'Modifier une catégorie';
$activePage = 'categories';
require 'header.php';
?>

<div class="flex items-end justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Catégories</p>
        <h1 class="mt-1 text-3xl font-bold">Modifier la catégorie</h1>
    </div>
    <a href="categories.php" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">Retour</a>
</div>

<?php if ($message !== ''): ?>
    <p class="rounded-lg border border-red-200 bg-red-50 p-3 text-red-700"><?= e($message) ?></p>
<?php endif; ?>

<section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <form method="post" class="grid gap-4 sm:grid-cols-2">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium">Nom</label>
            <input id="name" name="name" maxlength="80" value="<?= e($category['name']) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="type" class="mb-1 block text-sm font-medium">Type</label>
            <select id="type" name="type" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3">
                <option value="income" <?= $category['type'] === 'income' ? 'selected' : '' ?>>Revenu</option>
                <option value="expense" <?= $category['type'] === 'expense' ? 'selected' : '' ?>>Dépense</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <label for="description" class="mb-1 block text-sm font-medium">Description</label>
            <input id="description" name="description" maxlength="255" value="<?= e($category['description'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <button class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700 sm:col-span-2">Enregistrer</button>
    </form>
</section>

</main>
</body>
</html>
