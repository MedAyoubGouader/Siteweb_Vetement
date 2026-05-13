<?php
// admin/produits_mass_delete.php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/lib/flash.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids']) && is_array($_POST['ids'])) {
    $ids = $_POST['ids'];
    $successCount = 0;
    foreach ($ids as $id) {
        // Optionnel : Récupérer le produit pour supprimer l'image
        $product = getProductById($id);
        if ($product) {
            if ($product['image'] && file_exists(UPLOAD_DIR . '/' . $product['image'])) {
                unlink(UPLOAD_DIR . '/' . $product['image']);
            }
            if (deleteProduct($id)) {
                $successCount++;
            }
        }
    }
    setFlash('success', "$successCount produit(s) supprimé(s) avec succès.");
} else {
    setFlash('error', "Aucun produit sélectionné.");
}

header('Location: produits_list.php');
exit;
