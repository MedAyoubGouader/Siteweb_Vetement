<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_admin.php';
require_once __DIR__ . '/../app/lib/flash.php';
require_once __DIR__ . '/../app/models/Product.php';

requireAdminLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    deleteProduct($id);
    setFlash('success', "Produit supprimé.");
} catch (Exception $e) {
    setFlash('error', "Impossible de supprimer ce produit. Il est sûrement lié à des commandes existantes.");
}

header('Location: produits_list.php');
exit;
