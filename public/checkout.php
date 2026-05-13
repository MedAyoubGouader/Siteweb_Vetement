<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_client.php';
require_once __DIR__ . '/../app/lib/flash.php';
require_once __DIR__ . '/../app/lib/validators.php';
require_once __DIR__ . '/../app/models/Cart.php';
require_once __DIR__ . '/../app/models/Order.php';

requireClientLogin();

$client_id = $_SESSION['client_id'];
$cart = getActiveCart($client_id);
$items = getCartItems($cart['id']);

if (empty($items)) {
    setFlash('error', "Votre panier est vide.");
    header('Location: catalogue.php');
    exit;
}

$total = 0;
foreach ($items as $item) {
    $total += $item['sous_total'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = [
        'rue' => sanitizeInput($_POST['rue']),
        'ville' => sanitizeInput($_POST['ville']),
        'code_postal' => sanitizeInput($_POST['code_postal']),
        'pays' => sanitizeInput($_POST['pays'])
    ];

    if (empty($adresse['rue']) || empty($adresse['ville']) || empty($adresse['code_postal'])) {
        setFlash('error', "Veuillez remplir tous les champs de l'adresse.");
    } else {
        try {
            $commande_id = createOrder($client_id, $total, $cart['id'], $adresse);
            setFlash('success', "Votre commande a été passée avec succès. Elle sera réglée à la livraison.");
            header('Location: ' . BASE_URL . '/../client/commandes.php');
            exit;
        } catch (Exception $e) {
            setFlash('error', "Erreur lors de la création de la commande : " . $e->getMessage());
        }
    }
}

require_once __DIR__ . '/../partials/header.php';
?>

<h2>Validation de commande</h2>

<div style="display: flex; gap: 40px; margin-top: 20px;">
    <!-- Formulaire Adresse -->
    <div style="flex: 2;">
        <h3>Adresse de livraison</h3>
        <form method="post" action="" style="margin-top: 15px; background: #fff; padding: 20px; border: 1px solid var(--border-color); border-radius: 8px;">
            <div class="form-group">
                <label>Rue et numéro *</label>
                <input type="text" name="rue" class="form-control" required>
            </div>
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Code Postal *</label>
                    <input type="text" name="code_postal" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 2;">
                    <label>Ville *</label>
                    <input type="text" name="ville" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Pays</label>
                <input type="text" name="pays" class="form-control" value="France" required>
            </div>

            <p style="margin: 20px 0; font-weight:bold; color:var(--accent-color);">
                Mode de paiement : À la livraison uniquement.
            </p>

            <button type="submit" class="btn" style="width: 100%;">Confirmer la commande</button>
        </form>
    </div>

    <!-- Récapitulatif -->
    <div style="flex: 1;">
        <div style="background: #f9f9f9; padding: 20px; border: 1px solid var(--border-color); border-radius: 8px;">
            <h3>Récapitulatif</h3>
            <hr style="border:none; border-top:1px solid #ddd; margin: 15px 0;">
            <?php foreach ($items as $item): ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span><?= htmlspecialchars($item['nom']) ?> (x<?= $item['quantite'] ?>)</span>
                    <span><?= number_format($item['sous_total'], 2) ?> DT</span>
                </div>
            <?php endforeach; ?>
            <hr style="border:none; border-top:1px solid #ddd; margin: 15px 0;">
            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.2rem;">
                <span>TOTAL</span>
                <span><?= number_format($total, 2) ?> DT</span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

