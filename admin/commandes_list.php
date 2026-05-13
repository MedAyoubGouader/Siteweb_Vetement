<?php
require_once __DIR__ . '/../partials/admin_header.php';

global $pdo;
$stmt = $pdo->query("
    SELECT c.*, cl.nom as client_nom, cl.prenom as client_prenom 
    FROM commandes c 
    JOIN clients cl ON c.client_id = cl.id 
    ORDER BY c.date_commande DESC
");
$commandes = $stmt->fetchAll();
?>

<h2>Gestion des Commandes</h2>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID Commande</th>
            <th>Date</th>
            <th>Client</th>
            <th>Montant</th>
            <th>Statut Commande</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($commandes as $cmd): ?>
            <tr>
                <td>#<?= str_pad($cmd['id'], 5, '0', STR_PAD_LEFT) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                <td><?= htmlspecialchars($cmd['client_prenom'] . ' ' . $cmd['client_nom']) ?></td>
                <td><strong><?= number_format($cmd['montant_total'], 2) ?> DT</strong></td>
                <td>
                    <?php
                    $colors = [
                        'EN_COURS' => '#f39c12',
                        'VALIDEE' => '#3498db',
                        'PAYEE' => '#2ecc71',
                        'LIVREE' => '#27ae60',
                        'ANNULEE' => '#e74c3c'
                    ];
                    $color = $colors[$cmd['statut_commande']] ?? '#7f8c8d';
                    ?>
                    <span style="background: <?= $color ?>; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.85em;">
                        <?= $cmd['statut_commande'] ?>
                    </span>
                </td>
                <td>
                    <a href="commande_detail.php?id=<?= $cmd['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.85em;">Détail / Gérer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>

