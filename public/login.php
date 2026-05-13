<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/Client.php';
require_once __DIR__ . '/../app/lib/flash.php';
require_once __DIR__ . '/../app/lib/validators.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (isset($_SESSION['client_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($password)) {
        setFlash('error', "Veuillez remplir tous les champs.");
    } else {
        $client = getClientByEmail($email);
        if ($client && password_verify($password, $client['mot_de_passe'])) {
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['client_nom'] = $client['nom'];
            $_SESSION['client_prenom'] = $client['prenom'];
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        } else {
            setFlash('error', "Email ou mot de passe incorrect.");
        }
    }
}
require_once __DIR__ . '/../partials/header.php';
?>

<div style="max-width: 400px; margin: 0 auto;">
    <h2>Connexion Client</h2>
    <form method="post" action="">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        <button type="submit" class="btn">Se connecter</button>
        <p style="margin-top: 15px;">Pas de compte ? <a href="register.php">Inscrivez-vous</a></p>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
