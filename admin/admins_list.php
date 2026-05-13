<?php
// admin/admins_list.php
require_once __DIR__ . '/../partials/admin_header.php';

global $pdo;
$stmt = $pdo->query("SELECT * FROM administrateurs ORDER BY cree_le DESC");
$admins = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>Gestion des Administrateurs</h2>
    <a href="admins_add.php" class="btn">Ajouter un admin</a>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Date de Création</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($admins as $admin): ?>
            <tr>
                <td><?= $admin['id'] ?></td>
                <td><?= htmlspecialchars($admin['nom']) ?></td>
                <td><?= htmlspecialchars($admin['email']) ?></td>
                <td><?= htmlspecialchars($admin['cree_le']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>