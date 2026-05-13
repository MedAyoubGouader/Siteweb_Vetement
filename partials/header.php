<?php
// partials/header.php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/lib/auth_client.php';
require_once __DIR__ . '/../app/lib/flash.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dabchy - Explorez votre style</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container nav-container">
            <a href="<?= BASE_URL ?>/index.php" class="logo" style="color: var(--accent-color); font-size: 1.8rem; text-transform: uppercase;">DABCHY</a>
            <nav class="main-nav">
                <a href="<?= BASE_URL ?>/catalogue.php">Catalogue</a>
                <a href="<?= BASE_URL ?>/catalogue.php?cat=1">Homme</a>
                <a href="<?= BASE_URL ?>/catalogue.php?cat=2">Femme</a>
                <a href="<?= BASE_URL ?>/catalogue.php?cat=3">Enfant</a>
            </nav>
            <div class="user-actions">
                <a href="<?= BASE_URL ?>/panier.php" class="cart-btn">Panier</a>
                <?php if (isClientLoggedIn()): ?>
                    <a href="<?= BASE_URL ?>/../client/index.php">Mon Compte</a>
                    <a href="<?= BASE_URL ?>/logout.php">Déconnexion</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php">Connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="main-content">
        <div class="container">
            <?php $error = getFlash('error'); if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php $success = getFlash('success'); if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
