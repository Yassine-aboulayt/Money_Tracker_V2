<?php
require 'auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = ($_POST['type'] ?? '') === 'income' ? 'income' : 'expense';

    if ($name === '') {
        $message = 'Entrez un nom de catégorie.';
    } else {
        try {
            $query = $pdo->prepare(
                'INSERT INTO categories (users_id, name, type, description) VALUES (?, ?, ?, ?)'
            );
            $query->execute([$userId, $name, $type, $description]);
        } catch (PDOException $error) {
            $message = 'Une catégorie avec ce nom et ce type existe déjà.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $categoryId = (int)$_POST['delete'];
    $check = $pdo->prepare(
        'SELECT id FROM transactions WHERE category_id = ? AND users_id = ?'
    );
    $check->execute([$categoryId, $userId]);

    if ($check->fetch()) {
        $message = 'Impossible de supprimer une catégorie utilisée par une transaction.';
    } else {
        $delete = $pdo->prepare(
            'DELETE FROM categories WHERE id = ? AND users_id = ?'
        );
        $delete->execute([$categoryId, $userId]);
    }
}

$query = $pdo->prepare(
    'SELECT id, name, type, description FROM categories WHERE users_id = ? ORDER BY name'
);
$query->execute([$userId]);
$categories = $query->fetchAll();

$title = 'Catégories';
$activePage = 'categories';
require 'header.php';
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Organisation</p>
        <h1 class="mt-1 text-3xl font-bold">Mes catégories</h1>
        <p class="mt-2 text-slate-500">Créez des catégories pour vos revenus et dépenses.</p>
    </div>
</div>

<?php if ($message !== ''): ?>
    <p class="rounded-lg border border-red-200 bg-red-50 p-3 text-red-700"><?= e($message) ?></p>
<?php endif; ?>

<section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <h2 class="mb-5 text-xl font-semibold">Ajouter une catégorie</h2>
    <form method="post" class="grid gap-4 sm:grid-cols-2">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium">Nom</label>
            <input id="name" name="name" maxlength="80" required placeholder="Exemple : Alimentation" class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="type" class="mb-1 block text-sm font-medium">Type</label>
            <select id="type" name="type" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3">
                <option value="expense">Dépense</option>
                <option value="income">Revenu</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <label for="description" class="mb-1 block text-sm font-medium">Description</label>
            <input id="description" name="description" maxlength="255" placeholder="Description facultative" class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <button name="add" class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700 sm:col-span-2">Ajouter la catégorie</button>
    </form>
</section>

<section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    <h2 class="px-6 py-5 text-xl font-semibold">Catégories enregistrées</h2>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[650px] text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr><th class="px-6 py-3">Nom</th><th class="px-6 py-3">Type</th><th class="px-6 py-3">Description</th><th class="px-6 py-3">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!$categories): ?>
                    <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Aucune catégorie enregistrée.</td></tr>
                <?php endif; ?>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td class="px-6 py-3 font-medium"><?= e($category['name']) ?></td>
                        <td class="px-6 py-3"><?= $category['type'] === 'income' ? 'Revenu' : 'Dépense' ?></td>
                        <td class="px-6 py-3"><?= e($category['description'] ?? '') ?></td>
                        <td class="px-6 py-3">
                            <div class="flex gap-2">
                                <a class="rounded-lg bg-slate-100 px-3 py-2 font-medium text-slate-700 hover:bg-slate-200" href="edit_category.php?id=<?= (int)$category['id'] ?>">Modifier</a>
                                <form method="post" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                    <button name="delete" value="<?= (int)$category['id'] ?>" class="rounded-lg bg-red-50 px-3 py-2 font-medium text-red-700 hover:bg-red-100">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

</main>
</body>
</html>
