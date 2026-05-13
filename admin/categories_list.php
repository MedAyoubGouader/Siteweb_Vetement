<?php
require_once __DIR__ . '/../partials/admin_header.php';
require_once __DIR__ . '/../app/models/Category.php';

$categories = getAllCategories();
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>Gestion des Catégories</h2>
    <a href="categories_add.php" class="btn">Ajouter une catégorie</a>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th style="width: 150px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= htmlspecialchars($cat['nom']) ?></td>
                <td><?= htmlspecialchars(substr($cat['description'], 0, 50)) ?>...</td>
                <td>
                    <a href="categories_edit.php?id=<?= $cat['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.85em; background: #f39c12;">Éditer</a>
                    <a href="categories_delete.php?id=<?= $cat['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85em;" onclick="return confirm('Sûr de vouloir supprimer ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>
