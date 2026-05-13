<?php
// app/models/Product.php
require_once __DIR__ . '/../config/db.php';

function getAllProducts() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT p.*, c.nom as categorie_nom 
        FROM produits p 
        LEFT JOIN categories c ON p.categorie_id = c.id 
        ORDER BY p.est_solde DESC, p.cree_le DESC
    ");
    return $stmt->fetchAll();
}

function getProductsByCategory($categorie_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE categorie_id = ? ORDER BY est_solde DESC, cree_le DESC");
    $stmt->execute([$categorie_id]);
    return $stmt->fetchAll();
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addProduct($categorie_id, $nom, $description, $prix, $stock, $image, $est_solde = 0, $pourcentage_solde = 0) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO produits (categorie_id, nom, description, prix, stock, image, est_solde, pourcentage_solde) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$categorie_id, $nom, $description, $prix, $stock, $image, $est_solde, $pourcentage_solde]);
}

function updateProduct($id, $categorie_id, $nom, $description, $prix, $stock, $image, $est_solde = 0, $pourcentage_solde = 0) {
    global $pdo;
    if ($image) {
        $stmt = $pdo->prepare("UPDATE produits SET categorie_id=?, nom=?, description=?, prix=?, stock=?, image=?, est_solde=?, pourcentage_solde=? WHERE id=?");
        return $stmt->execute([$categorie_id, $nom, $description, $prix, $stock, $image, $est_solde, $pourcentage_solde, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE produits SET categorie_id=?, nom=?, description=?, prix=?, stock=?, est_solde=?, pourcentage_solde=? WHERE id=?");
        return $stmt->execute([$categorie_id, $nom, $description, $prix, $stock, $est_solde, $pourcentage_solde, $id]);
    }
}

function deleteProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
    return $stmt->execute([$id]);
}
