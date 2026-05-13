<?php
// api/add_to_cart.php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/models/Cart.php';

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$produit_id = isset($input['produit_id']) ? (int)$input['produit_id'] : 0;
$quantite = isset($input['quantite']) ? (int)$input['quantite'] : 1;

if (!isset($_SESSION['client_id'])) {
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter pour ajouter au panier.', 'redirect' => BASE_URL . '/login.php']);
    exit;
}

$client_id = $_SESSION['client_id'];
$product = getProductById($produit_id);

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Produit introuvable.']);
    exit;
}

if ($quantite > $product['stock']) {
    echo json_encode(['success' => false, 'message' => "Stock insuffisant. Maximum : {$product['stock']}"]);
    exit;
}

$cart = getActiveCart($client_id);

$prix_final = $product['prix'];
if (isset($product['est_solde']) && $product['est_solde']) {
    $prix_final = $product['prix'] - ($product['prix'] * $product['pourcentage_solde'] / 100);
}

addProductToCart($cart['id'], $produit_id, $quantite, $prix_final);

echo json_encode(['success' => true, 'message' => 'Ajouté au panier avec succès !']);
