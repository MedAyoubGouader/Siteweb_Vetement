<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_client.php';
require_once __DIR__ . '/../app/lib/flash.php';

requireClientLogin();

$client_id = $_SESSION['client_id'];
global $pdo;

$stmt = $pdo->prepare("SELECT * FROM commandes WHERE client_id = ? ORDER BY date_commande DESC");
$stmt->execute([$client_id]);
$commandes = $stmt->fetchAll();

require_once __DIR__ . '/../partials/header.php';
?>

<div style="display: flex; gap: 30px;">
    <aside style="width: 250px;">
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 10px;"><a href="index.php" style="color:inherit; text-decoration:none;">Mon Profil</a></li>
            <li style="margin-bottom: 10px;"><a href="commandes.php" style="color:var(--accent-color); font-weight:bold; text-decoration:none;">Mes Commandes</a></li>
            <li style="margin-bottom: 10px;"><a href="<?= BASE_URL ?>/logout.php" style="color:var(--error-color); text-decoration:none;">Déconnexion</a></li>
        </ul>
    </aside>

    <div style="flex: 1;">
        <h2>Historique de mes commandes</h2>
        
        <?php if (empty($commandes)): ?>
            <p>Vous n'avez passé aucune commande pour le moment.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td>#<?= str_pad($cmd['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                            <td><?= number_format($cmd['montant_total'], 2) ?> DT</td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 4px; background: #eee; font-size: 0.85em;">
                                    <?= htmlspecialchars($cmd['statut_commande']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="commande_detail.php?id=<?= $cmd['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em;">Détails</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

