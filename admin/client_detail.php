<?php
require_once __DIR__ . '/../partials/admin_header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
global $pdo;

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    setFlash('error', "Client introuvable.");
    echo "<script>window.location.href='clients_list.php';</script>";
    exit;
}

// Fetch orders for this client
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE client_id = ? ORDER BY date_commande DESC");
$stmt->execute([$id]);
$commandes = $stmt->fetchAll();
?>

<div style="display: flex; gap: 40px;">
    <!-- Fiche client -->
    <div style="flex: 1;">
        <h2>Détail Client #<?= $client['id'] ?></h2>
        <div class="card" style="background:#fff; padding:20px; margin-top:20px;">
            <p><strong>Nom :</strong> <?= htmlspecialchars($client['nom']) ?></p>
            <p><strong>Prénom :</strong> <?= htmlspecialchars($client['prenom']) ?></p>
            <p><strong>Email :</strong> <a href="mailto:<?= htmlspecialchars($client['email']) ?>"><?= htmlspecialchars($client['email']) ?></a></p>
            <p><strong>Téléphone :</strong> <?= htmlspecialchars($client['telephone'] ?? 'N/A') ?></p>
            <p><strong>Inscrit le :</strong> <?= date('d/m/Y à H:i', strtotime($client['cree_le'])) ?></p>
            <br>
            <a href="clients_list.php" class="btn" style="background:#95a5a6;">Retour à la liste</a>
        </div>
    </div>

    <!-- Commandes du client -->
    <div style="flex: 2;">
        <h2>Historique des commandes</h2>
        <?php if (empty($commandes)): ?>
            <p>Ce client n'a passé aucune commande.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Montant</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td>#<?= $cmd['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                            <td><?= $cmd['statut_commande'] ?></td>
                            <td><?= number_format($cmd['montant_total'], 2) ?> DT</td>
                            <td><a href="commande_detail.php?id=<?= $cmd['id'] ?>" class="btn" style="padding:4px 8px; font-size:0.85em;">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>

