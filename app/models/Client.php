<?php
// app/models/Client.php
require_once __DIR__ . '/../config/db.php';

function getClientByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function addClient($nom, $prenom, $email, $mot_de_passe, $telephone) {
    global $pdo;
    $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, email, mot_de_passe, telephone) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$nom, $prenom, $email, $hash, $telephone]);
}

function getAllClients() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM clients ORDER BY cree_le DESC");
    return $stmt->fetchAll();
}
