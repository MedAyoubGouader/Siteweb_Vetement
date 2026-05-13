<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_client.php';
require_once __DIR__ . '/../app/lib/flash.php';

requireClientLogin();

$client_id = $_SESSION['client_id'];
$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

global $pdo;

// Fetch Order
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE id = ? AND client_id = ?");
$stmt->execute([$commande_id, $client_id]);
$commande = $stmt->fetch();

if (!$commande) {
    setFlash('error', "Commande introuvable.");
    header('Location: commandes.php');
    exit;
}

// Fetch Address
$stmt = $pdo->prepare("SELECT * FROM adresse_livraison WHERE commande_id = ?");
$stmt->execute([$commande_id]);
$adresse = $stmt->fetch();

// Fetch Payment
$stmt = $pdo->prepare("SELECT * FROM paiements WHERE commande_id = ?");
$stmt->execute([$commande_id]);
$paiement = $stmt->fetch();

// Fetch Items
$stmt = $pdo->prepare("
    SELECT lc.*, p.nom, p.image 
    FROM ligne_commande lc 
    JOIN produits p ON lc.produit_id = p.id 
    WHERE lc.commande_id = ?
");
$stmt->execute([$commande_id]);
$items = $stmt->fetchAll();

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
        <h2>Détail de la commande #<?= str_pad($commande['id'], 5, '0', STR_PAD_LEFT) ?></h2>
        <p>Passée le <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></p>

        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <div class="card" style="flex: 1; padding: 15px;">
                <h3>Statuts</h3>
                <p>Commande : <strong><?= htmlspecialchars($commande['statut_commande']) ?></strong></p>
                <p>Paiement : <strong><?= htmlspecialchars($paiement['statut_paiement'] ?? 'N/A') ?></strong> (<?= htmlspecialchars($paiement['mode_paiement'] ?? '') ?>)</p>
            </div>
            <div class="card" style="flex: 1; padding: 15px;">
                <h3>Adresse de Livraison</h3>
                <?php if ($adresse): ?>
                    <p><?= htmlspecialchars($adresse['rue']) ?><br>
                    <?= htmlspecialchars($adresse['code_postal']) ?> <?= htmlspecialchars($adresse['ville']) ?><br>
                    <?= htmlspecialchars($adresse['pays']) ?></p>
                <?php else: ?>
                    <p>Aucune adresse enregistrée.</p>
                <?php endif; ?>
            </div>
        </div>

        <h3 style="margin-top: 30px;">Produits</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Qté</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nom']) ?></td>
                        <td><?= number_format($item['prix_vente'], 2) ?> DT</td>
                        <td><?= $item['quantite'] ?></td>
                        <td><?= number_format($item['sous_total'], 2) ?> DT</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL :</td>
                    <td style="font-weight: bold;"><?= number_format($commande['montant_total'], 2) ?> DT</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

