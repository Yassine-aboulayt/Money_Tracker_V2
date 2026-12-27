<?php
require 'auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$query = $pdo->prepare(
    'SELECT type, amount, transaction_date FROM transactions WHERE users_id = ?'
);
$query->execute([$userId]);
$transactions = $query->fetchAll();

$totalIncome = 0;
$totalExpense = 0;
$monthIncome = 0;
$monthExpense = 0;
$currentMonth = date('Y-m');

foreach ($transactions as $transaction) {
    $amount = (float)$transaction['amount'];
    $isThisMonth = substr($transaction['transaction_date'], 0, 7) === $currentMonth;

    if ($transaction['type'] === 'income') {
        $totalIncome += $amount;
        if ($isThisMonth) {
            $monthIncome += $amount;
        }
    } else {
        $totalExpense += $amount;
        if ($isThisMonth) {
            $monthExpense += $amount;
        }
    }
}

$balance = $totalIncome - $totalExpense;
$monthBalance = $monthIncome - $monthExpense;
$title = 'Tableau de bord';
$activePage = 'dashboard';
require 'header.php';
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Votre espace financier</p>
        <h1 class="mt-1 text-3xl font-bold">Bonjour 👋</h1>
        <p class="mt-2 text-slate-500">Voici le résumé de vos finances personnelles.</p>
    </div>
    <a class="rounded-lg bg-emerald-600 px-4 py-3 font-semibold text-white hover:bg-emerald-700" href="transactions.php?type=income">＋ Ajouter une opération</a>
</div>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <article class="rounded-2xl bg-emerald-700 p-6 text-white shadow-sm">
        <p class="text-sm text-emerald-100">Solde actuel</p>
        <p class="mt-3 text-3xl font-bold"><?= number_format($balance, 2, ',', ' ') ?> DH</p>
        <p class="mt-2 text-sm text-emerald-100">Revenus moins dépenses</p>
    </article>
    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <p class="text-sm text-slate-500">Revenus totaux</p>
        <p class="mt-3 text-3xl font-bold text-emerald-700"><?= number_format($totalIncome, 2, ',', ' ') ?> DH</p>
        <p class="mt-2 text-sm text-slate-500">Toutes vos entrées d’argent</p>
    </article>
    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <p class="text-sm text-slate-500">Dépenses totales</p>
        <p class="mt-3 text-3xl font-bold text-red-600"><?= number_format($totalExpense, 2, ',', ' ') ?> DH</p>
        <p class="mt-2 text-sm text-slate-500">Toutes vos sorties d’argent</p>
    </article>
    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <p class="text-sm text-slate-500">Solde du mois</p>
        <p class="mt-3 text-3xl font-bold"><?= number_format($monthBalance, 2, ',', ' ') ?> DH</p>
        <p class="mt-2 text-sm text-slate-500">Revenus moins dépenses du mois</p>
    </article>
</section>

<section class="grid gap-4 md:grid-cols-2">
    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Revenus du mois</h2>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm text-emerald-700">Ce mois</span>
        </div>
        <p class="mt-5 text-2xl font-bold text-emerald-700">+ <?= number_format($monthIncome, 2, ',', ' ') ?> DH</p>
        <a class="mt-4 inline-block font-medium text-emerald-700 hover:underline" href="transactions.php?type=income">Voir les revenus →</a>
    </article>
    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Dépenses du mois</h2>
            <span class="rounded-full bg-red-50 px-3 py-1 text-sm text-red-700">Ce mois</span>
        </div>
        <p class="mt-5 text-2xl font-bold text-red-600">− <?= number_format($monthExpense, 2, ',', ' ') ?> DH</p>
        <a class="mt-4 inline-block font-medium text-emerald-700 hover:underline" href="transactions.php?type=expense">Voir les dépenses →</a>
    </article>
</section>

</main>
</body>
</html>
