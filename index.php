<?php

require_once __DIR__ . '/src/plant.php';

$plants = getAllPlants();

// require_once __DIR__ . '/includes/header.php';

?>

<h1>Gestion des plantes</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Stock</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($plants as $plant): ?>
            <tr>
                <td><?= htmlspecialchars($plant['id']) ?></td>
                <td><?= htmlspecialchars($plant['nom']) ?></td>
                <td><?= htmlspecialchars($plant['prix_vente']) ?> DH</td>
                <td><?= htmlspecialchars($plant['stock']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- <?php require_once __DIR__ . '/includes/footer.php'; ?> -->