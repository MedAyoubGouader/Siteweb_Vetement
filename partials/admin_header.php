<?php
// partials/admin_header.php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_admin.php';
require_once __DIR__ . '/../app/lib/flash.php';
requireAdminLogin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Dabchy</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body { display: flex; min-height: 100vh; margin: 0; }
        .admin-sidebar { width: 250px; background: #333; color: #fff; padding: 20px; }
        .admin-sidebar a { color: #ccc; display: block; padding: 10px 0; text-decoration: none; }
        .admin-sidebar a:hover { color: #fff; }
        .admin-main { flex: 1; padding: 20px; background: #f9f9f9; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/admin_sidebar.php'; ?>
    <div class="admin-main">
        <?php $error = getFlash('error'); if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php $success = getFlash('success'); if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
