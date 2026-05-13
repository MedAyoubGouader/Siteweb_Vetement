<?php
// app/models/Order.php
require_once __DIR__ . '/../config/db.php';

function createOrder($client_id, $montant_total, $panier_id, $adresse) {
    global $pdo;
    try {
        $pdo->beginTransaction();

        // 1. Create order
        $stmt = $pdo->prepare("INSERT INTO commandes (client_id, montant_total, statut_commande) VALUES (?, ?, 'EN_COURS')");
        $stmt->execute([$client_id, $montant_total]);
        $commande_id = $pdo->lastInsertId();

        // 2. Add address
        $stmt = $pdo->prepare("INSERT INTO adresse_livraison (commande_id, rue, ville, code_postal, pays) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$commande_id, $adresse['rue'], $adresse['ville'], $adresse['code_postal'], $adresse['pays']]);

        // 3. Move cart items to order items and update stock
        $items = getCartItems($panier_id);
        foreach ($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO ligne_commande (commande_id, produit_id, quantite, prix_vente) VALUES (?, ?, ?, ?)");
            $stmt->execute([$commande_id, $item['produit_id'], $item['quantite'], $item['prix_unitaire']]);
            
            // Update stock
            $stmt = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantite'], $item['produit_id']]);
        }

        // 4. Create payment (pending)
        $stmt = $pdo->prepare("INSERT INTO paiements (commande_id, montant, mode_paiement, statut_paiement) VALUES (?, ?, 'A_LA_LIVRAISON', 'EN_ATTENTE')");
        $stmt->execute([$commande_id, $montant_total]);

        // 5. Deactivate cart
        deactivateCart($panier_id);

        $pdo->commit();
        return $commande_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}
