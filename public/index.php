<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/models/Category.php';

$recentProducts = getAllProducts(); // On pourrait créer une fonction getRecentProducts(4) dans Product.php
$recentProducts = array_slice($recentProducts, 0, 4); 

require_once __DIR__ . '/../partials/header.php';
?>

<section class="hero" style="text-align: center; padding: 80px 20px; background-color: var(--primary-color); color: #fff; margin-bottom: 50px; border-radius: 8px;">
    <h1 style="font-size: 3rem; margin-bottom: 10px; color: var(--accent-color);">Bienvenue sur Dabchy!</h1>
    <p style="font-size: 1.2rem; opacity: 0.9;">Votre nouvelle destination mode pour trouver les meilleurs vêtements et refaire votre garde-robe. (دَبْشي)</p>
    <a href="catalogue.php" class="btn" style="margin-top: 30px; background-color: var(--accent-color); color: #000; font-weight: bold; font-size: 1.1rem; padding: 15px 30px;">Découvrir la Collection</a>
</section>

<?php
// Lecture du cookie pour proposer le dernier produit consulté
if (isset($_COOKIE['last_viewed_product_id'])):
    $lastViewedId = (int)$_COOKIE['last_viewed_product_id'];
    $lastProduct = getProductById($lastViewedId);
    if ($lastProduct):
?>
<div style="background: white; border: 1px solid var(--accent-color); padding: 15px; border-radius: 5px; margin-bottom: 30px; display:flex; align-items:center; gap: 20px;">
    <img src="<?= BASE_URL ?>/uploads/produits/<?= htmlspecialchars($lastProduct['image']) ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
    <div>
        <h4 style="margin: 0; color: var(--primary-color);">Vous regardiez encore récemment...</h4>
        <strong><?= htmlspecialchars($lastProduct['nom']) ?></strong> - <span style="color: var(--accent-color); font-weight:bold;"><?= number_format($lastProduct['prix'], 2) ?> DT</span><br>
        <a href="produit.php?id=<?= $lastProduct['id'] ?>" style="color: var(--secondary-color); text-decoration: underline; font-size: 0.9rem;">Reprendre ma consultation</a>
    </div>
</div>
<?php 
    endif;
endif;
?>

<h2 style="border-left: 4px solid var(--accent-color); padding-left: 10px; margin-bottom: 25px;">Nouveautés & Promos</h2>
<div class="grid" style="margin-top: 20px;">
    <?php foreach ($recentProducts as $p): ?>
        <div class="card" style="position: relative;">
            <?php if (isset($p['est_solde']) && $p['est_solde']): ?>
                <div style="position: absolute; top: 10px; right: 10px; background: #e74c3c; color: white; padding: 5px 10px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; z-index: 2;">
                    -<?= $p['pourcentage_solde'] ?>%
                </div>
            <?php endif; ?>
            <?php if ($p['image']): ?>
                <img src="<?= BASE_URL ?>/uploads/produits/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" class="card-img">
            <?php else: ?>
                <div class="card-img" style="background:#eee; display:flex; align-items:center; justify-content:center; color:#999;">Pas d'image</div>
            <?php endif; ?>
            <div class="card-body">
                <h3><?= htmlspecialchars($p['nom']) ?></h3>
                <?php if (isset($p['est_solde']) && $p['est_solde']): ?>
                    <?php $prix_solde = $p['prix'] - ($p['prix'] * $p['pourcentage_solde'] / 100); ?>
                    <p style="margin: 10px 0;">
                        <span style="color: var(--accent-color); font-weight: bold; font-size: 1.2rem;"><?= number_format($prix_solde, 2) ?> DT</span>
                        <span style="text-decoration: line-through; color: #999; font-size: 0.9rem; margin-left: 5px;"><?= number_format($p['prix'], 2) ?> DT</span>
                    </p>
                <?php else: ?>
                    <p style="color: var(--accent-color); font-weight: bold; margin: 10px 0; font-size: 1.2rem;"><?= number_format($p['prix'], 2) ?> DT</p>
                <?php endif; ?>
                <a href="produit.php?id=<?= $p['id'] ?>" class="btn">Voir le produit</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

