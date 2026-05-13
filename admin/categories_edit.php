<?php
require_once __DIR__ . '/../partials/admin_header.php';
require_once __DIR__ . '/../app/models/Category.php';
require_once __DIR__ . '/../app/lib/validators.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = getCategoryById($id);

if (!$category) {
    setFlash('error', "Catégorie introuvable.");
    echo "<script>window.location.href='categories_list.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitizeInput($_POST['nom'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');

    if (empty($nom)) {
        setFlash('error', "Le nom est obligatoire.");
    } else {
        try {
            updateCategory($id, $nom, $description);
            setFlash('success', "Catégorie mise à jour.");
            echo "<script>window.location.href='categories_list.php';</script>";
            exit;
        } catch (Exception $e) {
            setFlash('error', "Erreur lors de la mise à jour.");
        }
    }
}
?>

<h2>Éditer une Catégorie</h2>

<form method="post" action="" style="max-width: 600px; background:#fff; padding:20px; border-radius:8px; border:1px solid #ddd; margin-top:20px;">
    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($category['nom']) ?>" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($category['description']) ?></textarea>
    </div>
    <button type="submit" class="btn">Mettre à jour</button>
    <a href="categories_list.php" class="btn" style="background:#95a5a6; margin-left:10px;">Annuler</a>
</form>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>
