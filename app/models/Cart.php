<?php
// app/models/Cart.php
require_once __DIR__ . '/../config/db.php';

function getActiveCart($client_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM paniers WHERE client_id = ? AND actif = TRUE LIMIT 1");
    $stmt->execute([$client_id]);
    $cart = $stmt->fetch();
    
    if (!$cart) {
        $stmt = $pdo->prepare("INSERT INTO paniers (client_id, actif) VALUES (?, TRUE)");
        $stmt->execute([$client_id]);
        return getActiveCart($client_id);
    }
    return $cart;
}

function getCartItems($panier_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT lp.*, p.nom, p.image, p.prix, p.stock 
        FROM ligne_panier lp 
        JOIN produits p ON lp.produit_id = p.id 
        WHERE lp.panier_id = ?
    ");
    $stmt->execute([$panier_id]);
    return $stmt->fetchAll();
}

function addProductToCart($panier_id, $produit_id, $quantite, $prix_unitaire) {
    global $pdo;
    // Check if product already in cart
    $stmt = $pdo->prepare("SELECT * FROM ligne_panier WHERE panier_id = ? AND produit_id = ?");
    $stmt->execute([$panier_id, $produit_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $newQty = $existing['quantite'] + $quantite;
        $stmt = $pdo->prepare("UPDATE ligne_panier SET quantite = ? WHERE id = ?");
        return $stmt->execute([$newQty, $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO ligne_panier (panier_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$panier_id, $produit_id, $quantite, $prix_unitaire]);
    }
}

function removeCartItem($ligne_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM ligne_panier WHERE id = ?");
    return $stmt->execute([$ligne_id]);
}

function deactivateCart($panier_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE paniers SET actif = FALSE WHERE id = ?");
    return $stmt->execute([$panier_id]);
}
