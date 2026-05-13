<?php
require_once __DIR__ . '/../partials/admin_header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
global $pdo;

// Fetch Order & Client
$stmt = $pdo->prepare("
    SELECT c.*, cl.nom as client_nom, cl.prenom as client_prenom, cl.email, cl.telephone 
    FROM commandes c 
    JOIN clients cl ON c.client_id = cl.id 
    WHERE c.id = ?
");
$stmt->execute([$id]);
$commande = $stmt->fetch();

if (!$commande) {
    setFlash('error', "Commande introuvable.");
    echo "<script>window.location.href='commandes_list.php';</script>";
    exit;
}

// Fetch Address
$stmt = $pdo->prepare("SELECT * FROM adresse_livraison WHERE commande_id = ?");
$stmt->execute([$id]);
$adresse = $stmt->fetch();

// Fetch Payment
$stmt = $pdo->prepare("SELECT * FROM paiements WHERE commande_id = ?");
$stmt->execute([$id]);
$paiement = $stmt->fetch();

// Fetch Items
$stmt = $pdo->prepare("
    SELECT lc.*, p.nom 
    FROM ligne_commande lc 
    JOIN produits p ON lc.produit_id = p.id 
    WHERE lc.commande_id = ?
");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>

<h2>Détail Commande #<?= str_pad($commande['id'], 5, '0', STR_PAD_LEFT) ?></h2>

<div style="display: flex; gap: 30px; margin-top: 20px;">
    <!-- Colonne info client & adresse -->
    <div style="flex: 1;">
        <div class="card" style="background:#fff; padding:15px; margin-bottom: 20px;">
            <h3>Client</h3>
            <p><strong><?= htmlspecialchars($commande['client_prenom'] . ' ' . $commande['client_nom']) ?></strong></p>
            <p><a href="mailto:<?= htmlspecialchars($commande['email']) ?>"><?= htmlspecialchars($commande['email']) ?></a></p>
            <p><?= htmlspecialchars($commande['telephone'] ?? '') ?></p>
        </div>
        
        <div class="card" style="background:#fff; padding:15px; margin-bottom: 20px;">
            <h3>Adresse de Livraison</h3>
            <?php if ($adresse): ?>
                <p><?= htmlspecialchars($adresse['rue']) ?><br>
                <?= htmlspecialchars($adresse['code_postal']) ?> <?= htmlspecialchars($adresse['ville']) ?><br>
                <?= htmlspecialchars($adresse['pays']) ?></p>
            <?php else: ?>
                <p>N/A</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Colonne Gérer les statuts -->
    <div style="flex: 1;">
        <div class="card" style="background:#fff; padding:15px; border-left: 4px solid var(--accent-color);">
            <h3>Mise à jour des statuts</h3>
            <form method="post" action="commandes_update_status.php" style="margin-top:15px;">
                <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                
                <div class="form-group">
                    <label>Statut de la commande</label>
                    <select name="statut_commande" class="form-control">
                        <option value="EN_COURS" <?= $commande['statut_commande'] === 'EN_COURS' ? 'selected' : '' ?>>En cours</option>
                        <option value="VALIDEE" <?= $commande['statut_commande'] === 'VALIDEE' ? 'selected' : '' ?>>Validée</option>
                        <option value="LIVREE" <?= $commande['statut_commande'] === 'LIVREE' ? 'selected' : '' ?>>Livrée</option>
                        <option value="ANNULEE" <?= $commande['statut_commande'] === 'ANNULEE' ? 'selected' : '' ?>>Annulée</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Statut du paiement (Paiement à la livraison)</label>
                    <select name="statut_paiement" class="form-control">
                        <option value="EN_ATTENTE" <?= ($paiement['statut_paiement'] ?? '') === 'EN_ATTENTE' ? 'selected' : '' ?>>En attente (Non payé)</option>
                        <option value="ACCEPTE" <?= ($paiement['statut_paiement'] ?? '') === 'ACCEPTE' ? 'selected' : '' ?>>Payer</option>
                    </select>
                </div>

                <button type="submit" class="btn" style="width: 100%;">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>

<h3 style="margin-top: 30px;">Contenu de la commande</h3>
<table class="admin-table">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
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
            <td style="font-weight: bold; font-size: 1.2rem;"><?= number_format($commande['montant_total'], 2) ?> DT</td>
        </tr>
    </tfoot>
</table>

<div style="margin-top: 20px;">
    <a href="commandes_list.php" class="btn" style="background:#95a5a6;">Retour à la liste</a>
</div>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>

