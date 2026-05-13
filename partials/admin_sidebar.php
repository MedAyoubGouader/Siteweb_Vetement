<?php
// partials/admin_sidebar.php
?>
<div class="admin-sidebar" style="background-color: var(--primary-color);">
    <h2 style="color: var(--accent-color); margin-bottom: 20px;">Dabchy Admin</h2>
    <nav>
        <a href="<?= ADMIN_URL ?>/index.php">Dashboard</a>
        <a href="<?= ADMIN_URL ?>/categories_list.php">Catégories</a>
        <a href="<?= ADMIN_URL ?>/produits_list.php">Produits</a>
        <a href="<?= ADMIN_URL ?>/commandes_list.php">Commandes</a>
        <a href="<?= ADMIN_URL ?>/clients_list.php">Clients</a>
        <a href="<?= ADMIN_URL ?>/admins_list.php">Administrateurs</a>
        <hr style="border-color:#555; margin: 20px 0;">
        <a href="<?= ADMIN_URL ?>/logout.php" style="color: #ff6b6b;">Déconnexion</a>
        <a href="<?= BASE_URL ?>/index.php" target="_blank" style="color: #6bc5ff;">Voir le site</a>
    </nav>
</div>
