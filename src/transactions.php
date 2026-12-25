<?php
require 'auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$type = ($_GET['type'] ?? '') === 'expense' ? 'expense' : 'income';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $amount = (float)($_POST['amount'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $date = $_POST['date'] ?? '';
    $categoryId = (int)($_POST['category'] ?? 0);

    $checkCategory = $pdo->prepare(
        'SELECT id FROM categories WHERE id = ? AND users_id = ? AND type = ?'
    );
    $checkCategory->execute([$categoryId, $userId, $type]);

    if (!$checkCategory->fetch()) {
        $message = 'Choisissez une catégorie valide.';
    } elseif ($amount <= 0) {
        $message = 'Le montant doit être supérieur à zéro.';
    } elseif ($description === '') {
        $message = 'Entrez une description.';
    } elseif (!strtotime($date)) {
        $message = 'Choisissez une date valide.';
    } else {
        $insert = $pdo->prepare(
            'INSERT INTO transactions (users_id, category_id, type, amount, description, transaction_date)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $insert->execute([$userId, $categoryId, $type, $amount, $description, $date]);
        header('Location: transactions.php?type=' . $type);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $transactionId = (int)$_POST['delete'];
    $delete = $pdo->prepare(
        'DELETE FROM transactions WHERE id = ? AND users_id = ?'
    );
    $delete->execute([$transactionId, $userId]);
}

$categoryQuery = $pdo->prepare(
    'SELECT id, name FROM categories WHERE users_id = ? AND type = ? ORDER BY name'
);
$categoryQuery->execute([$userId, $type]);
$categories = $categoryQuery->fetchAll();

$sql = 'SELECT transactions.*, categories.name AS category_name
        FROM transactions
        JOIN categories ON categories.id = transactions.category_id
        WHERE transactions.users_id = ? AND transactions.type = ?';
$values = [$userId, $type];

if (!empty($_GET['category'])) {
    $sql .= ' AND transactions.category_id = ?';
    $values[] = (int)$_GET['category'];
}

if (!empty($_GET['from'])) {
    $sql .= ' AND transactions.transaction_date >= ?';
    $values[] = $_GET['from'];
}

if (!empty($_GET['to'])) {
    $sql .= ' AND transactions.transaction_date <= ?';
    $values[] = $_GET['to'];
}

if (($_GET['sort'] ?? '') === 'amount') {
    $sql .= ' ORDER BY transactions.amount DESC';
} else {
    $sql .= ' ORDER BY transactions.transaction_date DESC';
}

$transactionQuery = $pdo->prepare($sql);
$transactionQuery->execute($values);
$transactions = $transactionQuery->fetchAll();

$title = $type === 'income' ? 'Revenus' : 'Dépenses';
$activePage = $type;
require 'header.php';
?>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Money Tracker</p>
        <h1 class="mt-1 text-3xl font-bold"><?= $type === 'income' ? 'Mes revenus' : 'Mes dépenses' ?></h1>
        <p class="mt-2 text-slate-500">Ajoutez et consultez vos opérations.</p>
    </div>
    <a href="#add" class="rounded-lg bg-emerald-600 px-4 py-3 font-semibold text-white hover:bg-emerald-700">＋ Nouvelle opération</a>
</div>

<?php if ($message !== ''): ?>
    <p class="rounded-lg border border-red-200 bg-red-50 p-3 text-red-700"><?= e($message) ?></p>
<?php endif; ?>

<section id="add" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <h2 class="mb-5 text-xl font-semibold">Ajouter <?= $type === 'income' ? 'un revenu' : 'une dépense' ?></h2>

    <?php if (!$categories): ?>
        <p class="mb-4 rounded-lg bg-amber-50 p-3 text-amber-800">
            Créez d’abord une catégorie de ce type dans <a class="font-semibold underline" href="categories.php">Catégories</a>.
        </p>
    <?php endif; ?>

    <form method="post" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div>
            <label for="amount" class="mb-1 block text-sm font-medium">Montant (DH)</label>
            <input id="amount" name="amount" type="number" min="0.01" step="0.01" required class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="description" class="mb-1 block text-sm font-medium">Description</label>
            <input id="description" name="description" maxlength="255" required class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="date" class="mb-1 block text-sm font-medium">Date</label>
            <input id="date" name="date" type="date" required class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="category" class="mb-1 block text-sm font-medium">Catégorie</label>
            <select id="category" name="category" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3">
                <option value="">Choisir une catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>"><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button name="add" class="self-end rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700" <?= !$categories ? 'disabled' : '' ?>>Ajouter</button>
    </form>
</section>

<section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-xl font-semibold">Historique</h2>
        <span class="text-sm text-slate-500"><?= count($transactions) ?> opération(s)</span>
    </div>

    <form method="get" class="mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <input type="hidden" name="type" value="<?= e($type) ?>">
        <div>
            <label for="filter-category" class="mb-1 block text-sm font-medium">Catégorie</label>
            <select id="filter-category" name="category" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3">
                <option value="">Toutes</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>" <?= (($_GET['category'] ?? '') == $category['id']) ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="from" class="mb-1 block text-sm font-medium">Du</label>
            <input id="from" type="date" name="from" value="<?= e($_GET['from'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="to" class="mb-1 block text-sm font-medium">Au</label>
            <input id="to" type="date" name="to" value="<?= e($_GET['to'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="sort" class="mb-1 block text-sm font-medium">Trier par</label>
            <select id="sort" name="sort" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3">
                <option value="date">Date</option>
                <option value="amount" <?= (($_GET['sort'] ?? '') === 'amount') ? 'selected' : '' ?>>Montant</option>
            </select>
        </div>
        <button class="self-end rounded-lg bg-slate-800 px-4 py-3 font-semibold text-white hover:bg-slate-700">Filtrer</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">Description</th><th class="px-4 py-3">Catégorie</th><th class="px-4 py-3">Montant</th><th class="px-4 py-3">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!$transactions): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Aucune opération trouvée.</td></tr>
                <?php endif; ?>
                <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <td class="px-4 py-3"><?= e(date('d/m/Y', strtotime($transaction['transaction_date']))) ?></td>
                        <td class="px-4 py-3 font-medium"><?= e($transaction['description']) ?></td>
                        <td class="px-4 py-3"><?= e($transaction['category_name']) ?></td>
                        <td class="px-4 py-3 font-semibold <?= $type === 'income' ? 'text-emerald-700' : 'text-red-600' ?>">
                            <?= $type === 'income' ? '+' : '-' ?> <?= number_format((float)$transaction['amount'], 2, ',', ' ') ?> DH
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <a href="edit_transaction.php?id=<?= (int)$transaction['id'] ?>" class="rounded-lg bg-slate-100 px-3 py-2 font-medium hover:bg-slate-200">Modifier</a>
                                <form method="post" onsubmit="return confirm('Supprimer cette opération ?')">
                                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                    <button name="delete" value="<?= (int)$transaction['id'] ?>" class="rounded-lg bg-red-50 px-3 py-2 font-medium text-red-700 hover:bg-red-100">Supprimer</button>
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
