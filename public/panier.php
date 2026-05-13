<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_client.php';
require_once __DIR__ . '/../app/lib/flash.php';
require_once __DIR__ . '/../app/models/Cart.php';
require_once __DIR__ . '/../app/models/Product.php';

requireClientLogin(); // Le client doit être connecté pour gérer son panier DB

$client_id = $_SESSION['client_id'];
$cart = getActiveCart($client_id);
$panier_id = $cart['id'];

// Gestion des actions POST (Ajouter, Modifier, Supprimer)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $produit_id = (int)$_POST['produit_id'];
        $quantite = (int)$_POST['quantite'];
        $product = getProductById($produit_id);
        
        if ($product && $product['stock'] >= $quantite) {
            addProductToCart($panier_id, $produit_id, $quantite, $product['prix']);
            setFlash('success', "Produit ajouté au panier.");
        } else {
            setFlash('error', "Stock insuffisant ou produit invalide.");
        }
    } elseif ($_POST['action'] === 'remove') {
        $ligne_id = (int)$_POST['ligne_id'];
        removeCartItem($ligne_id);
        setFlash('success', "Produit retiré du panier.");
    } elseif ($_POST['action'] === 'update') {
        // Optionnel : Mise à jour de quantité
    }
    header('Location: panier.php');
    exit;
}

$items = getCartItems($panier_id);
$total = 0;

require_once __DIR__ . '/../partials/header.php';
?>

<h2>Mon Panier</h2>

<?php if (empty($items)): ?>
    <p>Votre panier est vide.</p>
    <a href="catalogue.php" class="btn">Continuer mes achats</a>
<?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix Unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <?php $total += $item['sous_total']; ?>
                <tr>
                    <td><?= htmlspecialchars($item['nom']) ?></td>
                    <td><?= number_format($item['prix_unitaire'], 2) ?> DT</td>
                    <td><?= $item['quantite'] ?></td>
                    <td><?= number_format($item['sous_total'], 2) ?> DT</td>
                    <td>
                        <form method="post" action="panier.php" style="display:inline;">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="ligne_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9em;">Retirer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="text-align: right; margin-top: 20px;">
        <h3>Total : <?= number_format($total, 2) ?> DT</h3>
        <a href="checkout.php" class="btn" style="margin-top: 20px; font-size: 1.1rem;">Passer la commande</a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

