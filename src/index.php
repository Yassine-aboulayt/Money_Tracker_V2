<?php
require 'auth.php';
requireLogin();

$query = $pdo->prepare('SELECT * FROM transactions WHERE users_id = ?');
$query->execute([$_SESSION['user_id']]);

$totals = ['income' => 0, 'expense' => 0];
$month = ['income' => 0, 'expense' => 0];

foreach ($query->fetchAll() as $t) {
    $totals[$t['type']] += $t['amount'];

    if (substr($t['transaction_date'], 0, 7) === date('Y-m')) {
        $month[$t['type']] += $t['amount'];
    }
}

$title = 'Tableau de bord';
require 'header.php';
?>
<div class="mb-4 rounded-xl bg-emerald-700 p-6 text-white">
    Solde actuel
    <strong class="block text-3xl"><?= number_format($totals['income'] - $totals['expense'], 2) ?> DH</strong>
</div>
<div class="grid gap-4 sm:grid-cols-2">
    <p class="rounded-xl bg-white p-4 shadow">Total des revenus : <?= number_format($totals['income'], 2) ?> DH</p>
    <p class="rounded-xl bg-white p-4 shadow">Total des dépenses : <?= number_format($totals['expense'], 2) ?> DH</p>
    <p class="rounded-xl bg-white p-4 shadow">Revenus du mois : <?= number_format($month['income'], 2) ?> DH</p>
    <p class="rounded-xl bg-white p-4 shadow">Dépenses du mois : <?= number_format($month['expense'], 2) ?> DH</p>
</div>
</main>
</body>
</html>