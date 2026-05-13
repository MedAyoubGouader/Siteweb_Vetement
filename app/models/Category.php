<?php
// app/models/Category.php
require_once __DIR__ . '/../config/db.php';

function getAllCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    return $stmt->fetchAll();
}

function getCategoryById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addCategory($nom, $description) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO categories (nom, description) VALUES (?, ?)");
    return $stmt->execute([$nom, $description]);
}

function updateCategory($id, $nom, $description) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE categories SET nom = ?, description = ? WHERE id = ?");
    return $stmt->execute([$nom, $description, $id]);
}

function deleteCategory($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    return $stmt->execute([$id]);
}
