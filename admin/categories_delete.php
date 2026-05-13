<?php
// On n'inclut pas tout le header pour éviter l'affichage d'HTML inutile pendant une redirection
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_admin.php';
require_once __DIR__ . '/../app/lib/flash.php';
require_once __DIR__ . '/../app/models/Category.php';

requireAdminLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    deleteCategory($id);
    setFlash('success', "Catégorie supprimée.");
} catch (Exception $e) {
    // Probablement une contrainte de clé étrangère (produits liés)
    setFlash('error', "Impossible de supprimer. Vérifiez s'il y a des produits liés à cette catégorie.");
}

header('Location: categories_list.php');
exit;
