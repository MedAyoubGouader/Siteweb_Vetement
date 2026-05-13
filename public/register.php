<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Client.php';
require_once __DIR__ . '/../app/lib/flash.php';
require_once __DIR__ . '/../app/lib/validators.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitizeInput($_POST['nom'] ?? '');
    $prenom = sanitizeInput($_POST['prenom'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $telephone = sanitizeInput($_POST['telephone'] ?? '');
    $password = $_POST['mot_de_passe'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        setFlash('error', "Veuillez remplir tous les champs obligatoires.");
    } elseif (!isValidEmail($email)) {
        setFlash('error', "Format d'email invalide.");
    } else {
        $existing = getClientByEmail($email);
        if ($existing) {
            setFlash('error', "Cet email est déjà utilisé.");
        } else {
            if (addClient($nom, $prenom, $email, $password, $telephone)) {
                setFlash('success', "Inscription réussie. Connectez-vous !");
                header('Location: login.php');
                exit;
            } else {
                setFlash('error', "Erreur lors de l'inscription.");
            }
        }
    }
}
require_once __DIR__ . '/../partials/header.php';
?>

<div style="max-width: 500px; margin: 0 auto;">
    <h2>Inscription Client</h2>
    <form method="post" action="">
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control">
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Mot de passe *</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        <button type="submit" class="btn">S'inscrire</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
