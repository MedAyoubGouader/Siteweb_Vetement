<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/models/Category.php';

$categorie_id = isset($_GET['cat']) ? (int)$_GET['cat'] : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Construction de la requête pour inclure le filtre et la recherche (simplifié)
global $pdo;
$query = "SELECT p.*, c.nom as categorie_nom FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id WHERE 1=1";
$params = [];

if ($categorie_id) {
    $query .= " AND p.categorie_id = ?";
    $params[] = $categorie_id;
}
if ($search !== '') {
    $query .= " AND p.nom LIKE ?";
    $params[] = '%' . $search . '%';
}

$query .= " ORDER BY p.est_solde DESC, p.cree_le DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = getAllCategories();

require_once __DIR__ . '/../partials/header.php';
?>

<div style="display: flex; gap: 30px;">
    <!-- Sidebar filtres -->
    <aside style="width: 250px;">
        <h3>Recherche</h3>
        <form method="get" action="catalogue.php" style="margin-bottom: 20px;">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Mot-clé..." style="margin-bottom: 10px;">
            <?php if ($categorie_id): ?>
                <input type="hidden" name="cat" value="<?= $categorie_id ?>">
            <?php endif; ?>
            <button type="submit" class="btn" style="width:100%;">Rechercher</button>
        </form>

        <h3>Catégories</h3>
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 10px;">
                <a href="catalogue.php" style="color: <?= !$categorie_id ? 'var(--accent-color)' : 'inherit' ?>; text-decoration:none;">Toutes</a>
            </li>
            <?php foreach ($categories as $c): ?>
                <li style="margin-bottom: 10px;">
                    <a href="catalogue.php?cat=<?= $c['id'] ?><?= $search ? '&search='.urlencode($search) : '' ?>" 
                       style="color: <?= $categorie_id == $c['id'] ? 'var(--accent-color)' : 'inherit' ?>; text-decoration:none;">
                       <?= htmlspecialchars($c['nom']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <!-- Grille produits -->
    <div style="flex: 1;">
        <h2>Catalogue</h2>
        <?php if (empty($products)): ?>
            <p>Aucun produit trouvé.</p>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($products as $p): ?>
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
                            <span style="font-size: 0.8rem; color: #777;"><?= htmlspecialchars($p['categorie_nom'] ?? 'Général') ?></span>
                            <h3 style="font-size: 1.1rem; margin: 5px 0;"><?= htmlspecialchars($p['nom']) ?></h3>
                            <?php if (isset($p['est_solde']) && $p['est_solde']): ?>
                                <?php $prix_solde = $p['prix'] - ($p['prix'] * $p['pourcentage_solde'] / 100); ?>
                                <p style="margin-bottom: 15px;">
                                    <span style="color: var(--accent-color); font-weight: bold; font-size: 1.2rem;"><?= number_format($prix_solde, 2) ?> DT</span>
                                    <span style="text-decoration: line-through; color: #999; font-size: 0.9rem; margin-left: 5px;"><?= number_format($p['prix'], 2) ?> DT</span>
                                </p>
                            <?php else: ?>
                                <p style="color: var(--accent-color); font-weight: bold; margin-bottom: 15px; font-size: 1.2rem;"><?= number_format($p['prix'], 2) ?> DT</p>
                            <?php endif; ?>
                            <a href="produit.php?id=<?= $p['id'] ?>" class="btn" style="width: 100%;">Voir le produit</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

