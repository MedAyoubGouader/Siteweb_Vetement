<?php
require_once __DIR__ . '/../partials/admin_header.php';
global $pdo;

// Récupération des statistiques
$stats = [];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM produits");
$stats['produits'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM commandes");
$stats['commandes'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM clients");
$stats['clients'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT SUM(montant_total) as CA FROM commandes WHERE statut_commande IN ('VALIDEE', 'PAYEE', 'LIVREE')");
$ca = $stmt->fetch()['CA'];
$stats['ca'] = $ca ? $ca : 0;
?>

<h2>Tableau de Bord</h2>

<div class="grid" style="margin-top: 20px;">
    <div class="card" style="background:#fff; border-left: 4px solid var(--accent-color);">
        <div class="card-body">
            <h3>Produits Actifs</h3>
            <p style="font-size: 2rem; font-weight: bold; margin-top: 10px;"><?= $stats['produits'] ?></p>
        </div>
    </div>
    <div class="card" style="background:#fff; border-left: 4px solid var(--success-color);">
        <div class="card-body">
            <h3>Commandes</h3>
            <p style="font-size: 2rem; font-weight: bold; margin-top: 10px;"><?= $stats['commandes'] ?></p>
        </div>
    </div>
    <div class="card" style="background:#fff; border-left: 4px solid #f1c40f;">
        <div class="card-body">
            <h3>Clients</h3>
            <p style="font-size: 2rem; font-weight: bold; margin-top: 10px;"><?= $stats['clients'] ?></p>
        </div>
    </div>
    <div class="card" style="background:#fff; border-left: 4px solid #8e44ad;">
        <div class="card-body">
            <h3>Chiffre d'Affaires</h3>
            <p style="font-size: 2rem; font-weight: bold; margin-top: 10px;"><?= number_format($stats['ca'], 2) ?> DT</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>

