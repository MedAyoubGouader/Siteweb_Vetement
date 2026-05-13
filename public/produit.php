<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/lib/flash.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($id);

if (!$product) {
    setFlash('error', "Produit introuvable.");
    header('Location: catalogue.php');
    exit;
}

// Mise en place d'un COOKIE pour mémoriser le dernier produit vu
setcookie('last_viewed_product_id', (string)$id, time() + (86400 * 30), "/");

require_once __DIR__ . '/../partials/header.php';
?>

<div style="display: flex; flex-wrap: wrap; gap: 50px; margin-top: 40px; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
    <!-- Image -->
    <div style="flex: 1; min-width: 300px;">
        <?php if ($product['image']): ?>
            <img src="<?= BASE_URL ?>/uploads/produits/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['nom']) ?>" style="width: 100%; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); object-fit: cover;">
        <?php else: ?>
            <div style="width: 100%; height: 400px; background:#eee; display:flex; align-items:center; justify-content:center; color:#999; border-radius: 8px;">Pas d'image illustratrice</div>
        <?php endif; ?>
    </div>

    <!-- Infos -->
    <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; justify-content: center; position: relative;">
        <?php if (isset($product['est_solde']) && $product['est_solde']): ?>
            <div style="display: inline-block; background: #e74c3c; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; font-size: 1rem; margin-bottom: 10px; width: max-content;">
                🔥 PROMO -<?= $product['pourcentage_solde'] ?>%
            </div>
        <?php endif; ?>
        <h1 style="font-size: 2.5rem; margin-bottom: 10px; color: var(--primary-color);"><?= htmlspecialchars($product['nom']) ?></h1>
        
        <?php if (isset($product['est_solde']) && $product['est_solde']): ?>
            <?php $prix_solde = $product['prix'] - ($product['prix'] * $product['pourcentage_solde'] / 100); ?>
            <p style="margin-bottom: 25px;">
                <span style="font-size: 2.5rem; color: var(--accent-color); font-weight: bold;"><?= number_format($prix_solde, 2) ?> DT</span>
                <span style="text-decoration: line-through; color: #999; font-size: 1.2rem; margin-left: 10px;"><?= number_format($product['prix'], 2) ?> DT</span>
            </p>
        <?php else: ?>
            <p style="font-size: 2.5rem; color: var(--accent-color); font-weight: bold; margin-bottom: 25px;">
                <?= number_format($product['prix'], 2) ?> DT
            </p>
        <?php endif; ?>
        
        <div style="margin-bottom: 30px; line-height: 1.8; color: var(--secondary-color); font-size: 1.1rem; border-left: 4px solid var(--border-color); padding-left: 15px;">
            <?= nl2br(htmlspecialchars($product['description'])) ?>
        </div>

        <?php if ($product['stock'] > 0): ?>
            <div style="margin-bottom: 25px; padding: 15px; background: #eefaf3; border-radius: 8px; color: var(--success-color);">
                <strong>✅ En stock</strong> (<?= $product['stock'] ?> disponibles)
            </div>

            <form id="addToCartForm" style="display: flex; gap: 15px; align-items: center; background: #fdfdfd; padding: 20px; border-radius: 8px; border: 1px solid var(--border-color);">
                <input type="hidden" name="produit_id" value="<?= $product['id'] ?>" id="prodId">
                <div style="display: flex; flex-direction: column;">
                    <label style="font-size: 0.9rem; font-weight: bold; margin-bottom: 5px; color: var(--secondary-color);">Quantité</label>
                    <input type="number" name="quantite" id="prodQty" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control" style="width: 80px; text-align: center; font-size: 1.1rem; padding: 8px;">
                </div>
                <button type="button" id="btnAddToCart" class="btn" style="flex: 1; padding: 15px; font-size: 1.2rem; background-color: var(--primary-color); text-transform: uppercase; letter-spacing: 1px;">🛒 Ajouter au panier</button>
            </form>
            <div id="cartResult" style="margin-top: 15px; font-weight: bold; font-size: 1.1rem;"></div>

            <script>
            document.getElementById('btnAddToCart').addEventListener('click', function() {
                const btn = this;
                const resultDiv = document.getElementById('cartResult');
                const pid = document.getElementById('prodId').value;
                const pqty = document.getElementById('prodQty').value;
                
                btn.innerHTML = 'Traitement...';
                btn.disabled = true;

                // Appel de l'API avec fetch() (Exigence du projet)
                fetch('../api/add_to_cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ produit_id: pid, quantite: pqty })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        resultDiv.style.color = 'var(--success-color)';
                        resultDiv.innerHTML = data.message + ' <a href="panier.php" style="color: var(--accent-color); text-decoration: underline;">Voir le panier</a>';
                        btn.style.backgroundColor = 'var(--success-color)';
                        btn.innerHTML = '✔ Ajouté !';
                    } else {
                        if (data.redirect) {
                            window.location.href = data.redirect; // Redirection si non connecté
                        } else {
                            resultDiv.style.color = 'var(--error-color)';
                            resultDiv.innerHTML = 'Erreur : ' + data.message;
                            btn.innerHTML = '🛒 Réessayer';
                        }
                    }
                })
                .catch(err => {
                    resultDiv.style.color = 'var(--error-color)';
                    resultDiv.innerHTML = 'Erreur réseau, veuillez réessayer.';
                    btn.innerHTML = '🛒 Ajouter au panier';
                })
                .finally(() => {
                    setTimeout(() => { btn.disabled = false; }, 2000);
                });
            });
            </script>
        <?php else: ?>
            <p style="padding: 15px; background: #fdf0ed; border-radius: 8px; color: var(--error-color); font-weight: bold; text-align: center;">Victime de son succès : Rupture de stock temporaire 😢</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

