<?php
// app/models/Admin.php
require_once __DIR__ . '/../config/db.php';

function getAdminByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM administrateurs WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}
