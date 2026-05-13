<?php
require_once __DIR__ . '/../partials/admin_header.php';
require_once __DIR__ . '/../app/models/Client.php';

$clients = getAllClients();
?>

<h2>Gestion des Clients</h2>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Date Inscription</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= $client['id'] ?></td>
                <td><?= htmlspecialchars($client['nom']) ?></td>
                <td><?= htmlspecialchars($client['prenom']) ?></td>
                <td><?= htmlspecialchars($client['email']) ?></td>
                <td><?= htmlspecialchars($client['telephone'] ?? 'N/A') ?></td>
                <td><?= date('d/m/Y', strtotime($client['cree_le'])) ?></td>
                <td>
                    <a href="client_detail.php?id=<?= $client['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.85em;">Détail / Commandes</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>
