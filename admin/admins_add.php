<?php
// admin/admins_add.php
require_once __DIR__ . '/../partials/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (empty($nom) || empty($email) || empty($mot_de_passe)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        global $pdo;
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM administrateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé par un autre administrateur.";
        } else {
            $hashedPassword = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO administrateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            if ($stmt->execute([$nom, $email, $hashedPassword])) {
                setFlash('success', "Administrateur ajouté avec succès.");
                header('Location: admins_list.php');
                exit;
            } else {
                $error = "Erreur lors de l'ajout.";
            }
        }
    }
}
?>

<h2>Ajouter un Administrateur</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="" method="POST" class="auth-form" style="max-width: 500px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <div class="form-group" style="margin-bottom: 15px;">
        <label>Nom complet</label>
        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required style="width: 100%; padding: 8px;">
    </div>
    <div class="form-group" style="margin-bottom: 15px;">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required style="width: 100%; padding: 8px;">
    </div>
    <div class="form-group" style="margin-bottom: 20px;">
        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control" required style="width: 100%; padding: 8px;">
    </div>
    <div style="display: flex; gap: 10px;">
        <button type="submit" class="btn" style="background-color: var(--primary-color);">Ajouter l'admin</button>
        <a href="admins_list.php" class="btn" style="background-color: #888;">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>