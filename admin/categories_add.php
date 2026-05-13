<?php
require_once __DIR__ . '/../partials/admin_header.php';
require_once __DIR__ . '/../app/models/Category.php';
require_once __DIR__ . '/../app/lib/validators.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitizeInput($_POST['nom'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');

    if (empty($nom)) {
        setFlash('error', "Le nom est obligatoire.");
    } else {
        try {
            addCategory($nom, $description);
            setFlash('success', "Catégorie ajoutée.");
            echo "<script>window.location.href='categories_list.php';</script>";
            exit;
        } catch (Exception $e) {
            setFlash('error', "Erreur (peut-être un nom en double).");
        }
    }
}
?>

<h2>Ajouter une Catégorie</h2>

<form method="post" action="" style="max-width: 600px; background:#fff; padding:20px; border-radius:8px; border:1px solid #ddd; margin-top:20px;">
    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
    </div>
    <button type="submit" class="btn">Enregistrer</button>
    <a href="categories_list.php" class="btn" style="background:#95a5a6; margin-left:10px;">Annuler</a>
</form>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>
