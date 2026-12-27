<?php
require 'auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$transactionId = (int)($_GET['id'] ?? 0);
$message = '';

$query = $pdo->prepare('SELECT * FROM transactions WHERE id = ? AND users_id = ?');
$query->execute([$transactionId, $userId]);
$transaction = $query->fetch();

if (!$transaction) {
    http_response_code(404);
    exit('Transaction introuvable.');
}

$categoryQuery = $pdo->prepare(
    'SELECT id, name FROM categories WHERE users_id = ? AND type = ? ORDER BY name'
);
$categoryQuery->execute([$userId, $transaction['type']]);
$categories = $categoryQuery->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $date = $_POST['date'] ?? '';
    $categoryId = (int)($_POST['category'] ?? 0);

    $checkCategory = $pdo->prepare(
        'SELECT id FROM categories WHERE id = ? AND users_id = ? AND type = ?'
    );
    $checkCategory->execute([$categoryId, $userId, $transaction['type']]);

    if (!$checkCategory->fetch()) {
        $message = 'Choisissez une catégorie valide.';
    } elseif ($amount <= 0) {
        $message = 'Le montant doit être supérieur à zéro.';
    } elseif ($description === '') {
        $message = 'Entrez une description.';
    } elseif (!strtotime($date)) {
        $message = 'Choisissez une date valide.';
    } else {
        $update = $pdo->prepare(
            'UPDATE transactions
             SET category_id = ?, amount = ?, description = ?, transaction_date = ?
             WHERE id = ? AND users_id = ?'
        );
        $update->execute([$categoryId, $amount, $description, $date, $transactionId, $userId]);
        header('Location: transactions.php?type=' . $transaction['type']);
        exit;
    }
}

$title = 'Modifier une opération';
$activePage = $transaction['type'];
require 'header.php';
?>

<div class="flex items-end justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700"><?= $transaction['type'] === 'income' ? 'Revenus' : 'Dépenses' ?></p>
        <h1 class="mt-1 text-3xl font-bold">Modifier l’opération</h1>
    </div>
    <a href="transactions.php?type=<?= e($transaction['type']) ?>" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">Retour</a>
</div>

<?php if ($message !== ''): ?>
    <p class="rounded-lg border border-red-200 bg-red-50 p-3 text-red-700"><?= e($message) ?></p>
<?php endif; ?>

<section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <form method="post" class="grid gap-4 sm:grid-cols-2">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div>
            <label for="amount" class="mb-1 block text-sm font-medium">Montant (DH)</label>
            <input id="amount" type="number" name="amount" min="0.01" step="0.01" value="<?= e($transaction['amount']) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="date" class="mb-1 block text-sm font-medium">Date</label>
            <input id="date" type="date" name="date" value="<?= e($transaction['transaction_date']) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="description" class="mb-1 block text-sm font-medium">Description</label>
            <input id="description" name="description" maxlength="255" value="<?= e($transaction['description']) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-3">
        </div>
        <div>
            <label for="category" class="mb-1 block text-sm font-medium">Catégorie</label>
            <select id="category" name="category" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3">
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>" <?= (int)$category['id'] === (int)$transaction['category_id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700 sm:col-span-2">Enregistrer les changements</button>
    </form>
</section>

</main>
</body>
</html>
