<?php
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Product.php';

header('Content-Type: application/json');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $product = getProductById($id);
    if ($product) {
        // Retourne le stock au format JSON
        echo json_encode([
            'success' => true,
            'stock' => (int)$product['stock'],
            'message' => ($product['stock'] > 10) ? 'En stock' : 'Dernières pièces'
        ]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Produit introuvable']);