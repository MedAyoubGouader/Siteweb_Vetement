<?php
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/lib/auth_admin.php';
require_once __DIR__ . '/../app/lib/flash.php';
require_once __DIR__ . '/../app/lib/validators.php';

requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commande_id = (int)($_POST['commande_id'] ?? 0);
    $statut_commande = $_POST['statut_commande'] ?? '';
    $statut_paiement = $_POST['statut_paiement'] ?? '';

    global $pdo;

    $allowedCmd = ['EN_COURS', 'VALIDEE', 'PAYEE', 'ANNULEE', 'LIVREE'];
    $allowedPaiement = ['EN_ATTENTE', 'ACCEPTE', 'REFUSE'];

    if (in_array($statut_commande, $allowedCmd) && in_array($statut_paiement, $allowedPaiement)) {
        try {
            $pdo->beginTransaction();

            // Update order status
            $stmt = $pdo->prepare("UPDATE commandes SET statut_commande = ? WHERE id = ?");
            $stmt->execute([$statut_commande, $commande_id]);

            // Update payment status (also update date_paiement if accepted)
            if ($statut_paiement === 'ACCEPTE') {
                $stmt = $pdo->prepare("UPDATE paiements SET statut_paiement = ?, date_paiement = CURRENT_TIMESTAMP WHERE commande_id = ?");
                $stmt->execute([$statut_paiement, $commande_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE paiements SET statut_paiement = ?, date_paiement = NULL WHERE commande_id = ?");
                $stmt->execute([$statut_paiement, $commande_id]);
            }

            // Also, if order is CANCELLED (ANNULEE), we could restore stock here (Optional but good practice)
            // This script handles pure update. Real logic could trigger stock restore.

            $pdo->commit();
            setFlash('success', "Le statut de la commande et du paiement a été mis à jour.");
        } catch (Exception $e) {
            $pdo->rollBack();
            setFlash('error', "Une erreur est survenue.");
        }
    } else {
        setFlash('error', "Données invalides.");
    }
}

header("Location: commande_detail.php?id=" . ($commande_id ?? 0));
exit;
