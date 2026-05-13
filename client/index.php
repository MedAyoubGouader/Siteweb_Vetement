<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_client.php';
require_once __DIR__ . '/../app/lib/flash.php';

requireClientLogin();

require_once __DIR__ . '/../partials/header.php';
?>

<div style="display: flex; gap: 30px;">
    <aside style="width: 250px;">
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 10px;"><a href="index.php" style="color:var(--accent-color); font-weight:bold; text-decoration:none;">Mon Profil</a></li>
            <li style="margin-bottom: 10px;"><a href="commandes.php" style="color:inherit; text-decoration:none;">Mes Commandes</a></li>
            <li style="margin-bottom: 10px;"><a href="<?= BASE_URL ?>/logout.php" style="color:var(--error-color); text-decoration:none;">Déconnexion</a></li>
        </ul>
    </aside>

    <div style="flex: 1;">
        <h2>Mon Espace Client</h2>
        <p>Bienvenue, <strong><?= htmlspecialchars($_SESSION['client_prenom'] . ' ' . $_SESSION['client_nom']) ?></strong> !</p>
        
        <div class="card" style="margin-top: 20px; padding: 20px;">
            <h3>Gérez votre compte</h3>
            <p>Utilisez le menu de gauche pour consulter vos commandes et gérer vos informations.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
