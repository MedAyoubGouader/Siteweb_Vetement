<?php
require_once __DIR__ . '/../partials/admin_header.php';
require_once __DIR__ . '/../app/models/Product.php';

$products = getAllProducts();
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>Gestion des Produits</h2>
    <a href="produits_add.php" class="btn">Ajouter un produit</a>
</div>

<form action="produits_mass_delete.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer tous les produits sélectionnés ?');">
<div style="margin-bottom: 15px;">
    <button type="submit" class="btn btn-danger">Supprimer la sélection</button>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th style="width: 40px;"><input type="checkbox" id="selectAll"></th>
            <th>ID</th>
            <th>Image</th>
            <th>Catégorie</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Stock</th>
            <th style="width: 150px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><input type="checkbox" name="ids[]" value="<?= $p['id'] ?>" class="rowCheckbox"></td>
                <td><?= $p['id'] ?></td>
                <td>
                    <?php if ($p['image']): ?>
                        <img src="<?= BASE_URL ?>/uploads/produits/<?= htmlspecialchars($p['image']) ?>" alt="Image" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['categorie_nom']) ?></td>
                <td><?= htmlspecialchars($p['nom']) ?></td>
                <td><?= number_format($p['prix'], 2) ?> DT</td>
                <td>
                    <span style="color: <?= $p['stock'] > 0 ? 'var(--success-color)' : 'var(--error-color)' ?>; font-weight: bold;">
                        <?= $p['stock'] ?>
                    </span>
                </td>
                <td>
                    <a href="produits_edit.php?id=<?= $p['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.85em; background: #f39c12;">Éditer</a>
                    <a href="produits_delete.php?id=<?= $p['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85em;" onclick="return confirm('Sûr de vouloir supprimer ce produit ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</form>

<script>
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.rowCheckbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>

