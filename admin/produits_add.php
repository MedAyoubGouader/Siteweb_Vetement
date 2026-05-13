<?php
require_once __DIR__ . '/../partials/admin_header.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/models/Category.php';
require_once __DIR__ . '/../app/lib/validators.php';
require_once __DIR__ . '/../app/lib/uploads.php';

$categories = getAllCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitizeInput($_POST['nom'] ?? '');
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);
    $description = sanitizeInput($_POST['description'] ?? '');
    $prix = (float)($_POST['prix'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $est_solde = isset($_POST['est_solde']) ? 1 : 0;
    $pourcentage_solde = (int)($_POST['pourcentage_solde'] ?? 0);
    
    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image']);
        if ($uploadResult) {
            $imageName = $uploadResult;
        } else {
            setFlash('error', "Erreur lors de l'upload de l'image. Formats acceptés : JPG, PNG, GIF, WEBP.");
        }
    }

    if (empty($nom) || empty($categorie_id) || $prix <= 0) {
        setFlash('error', "Veuillez remplir les champs obligatoires (Nom, Catégorie, Prix > 0).");
    } else {
        try {
            addProduct($categorie_id, $nom, $description, $prix, $stock, $imageName, $est_solde, $pourcentage_solde);
            setFlash('success', "Produit ajouté avec succès.");
            echo "<script>window.location.href='produits_list.php';</script>";
            exit;
        } catch (Exception $e) {
            setFlash('error', "Erreur lors de l'ajout du produit.");
        }
    }
}
?>

<h2>Ajouter un Produit</h2>

<form method="post" action="" enctype="multipart/form-data" style="max-width: 600px; background:#fff; padding:20px; border-radius:8px; border:1px solid #ddd; margin-top:20px;">
    <div class="form-group">
        <label>Catégorie *</label>
        <select name="categorie_id" class="form-control" required>
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Nom du produit *</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
    </div>
    <div style="display: flex; gap: 15px;">
        <div class="form-group" style="flex: 1;">
            <label>Prix (DT) *</label>
            <input type="number" step="0.01" name="prix" class="form-control" required>
        </div>
        <div class="form-group" style="flex: 1;">
            <label>Stock *</label>
            <input type="number" name="stock" class="form-control" required value="0">
        </div>
    </div>
    
    <div style="display: flex; gap: 15px; background: #fff5e6; padding: 15px; border-radius: 5px; border: 1px solid #ffdcb0; margin-bottom: 15px;">
        <div class="form-group" style="flex: 1;">
            <label style="color: #d35400; font-weight: bold;"><input type="checkbox" name="est_solde" value="1" id="isPromoCb"> Mettre en solde ?</label>
        </div>
        <div class="form-group" style="flex: 1;" id="promoDiv" style="display: none;">
            <label style="color: #d35400;">Pourcentage de solde (%)</label>
            <input type="number" name="pourcentage_solde" id="promoPercent" class="form-control" min="0" max="99" value="0">
        </div>
    </div>
    
    <script>
        document.getElementById('isPromoCb').addEventListener('change', function() {
            const promoDiv = document.getElementById('promoDiv');
            const percentInput = document.getElementById('promoPercent');
            if(this.checked) {
                promoDiv.style.opacity = 1;
                percentInput.required = true;
            } else {
                promoDiv.style.opacity = 0.5;
                percentInput.required = false;
                percentInput.value = 0;
            }
        });
        // Initializer au chargement
        document.getElementById('promoDiv').style.opacity = document.getElementById('isPromoCb').checked ? 1 : 0.5;
    </script>

    <div class="form-group">
        <label>Image du produit (Optionnel)</label>
        <input type="file" name="image" class="form-control" accept="image/png, image/jpeg, image/gif, image/webp">
    </div>

    <button type="submit" class="btn">Enregistrer</button>
    <a href="produits_list.php" class="btn" style="background:#95a5a6; margin-left:10px;">Annuler</a>
</form>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>

