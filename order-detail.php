
<?php

require_once __DIR__ . '/src/plant.php';

// Récupérer l'ID depuis l'URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit("Identifiant de commande invalide.");
}

// Récupérer les données
$order = getOrderById($id);

if (!$order) {
    http_response_code(404);
    exit("Commande introuvable.");
}

$items = getOrderItems($id);
$total = getOrderTotal($id);

// Classe CSS selon le statut
$statusClass = match ($order['statut']) {
    'Livrée' => 'success',
    'En attente' => 'warning',
    'Annulée' => 'danger',
    default => ''
};

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Détail commande — FloraDesk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="layout">

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            🌿 <span>FloraDesk<br><small>ADMIN</small></span>
            <button class="close" id="closeMenu">x</button>
        </div>

        <nav>
            <a href="index.php">▦ Tableau de bord</a>
            <a href="plants.php">🌱 Plantes</a>
            <a class="active" href="orders.php">🛒 Commandes</a>
        </nav>

        <a class="logout" href="#">↪ Déconnexion</a>

    </aside>

    <div class="overlay" id="overlay"></div>

    <main class="main">

        <header class="topbar">
            <button class="menu" id="openMenu">☰</button>

            <strong>
                Détail de la commande #<?= (int)$order['id'] ?>
            </strong>

            <div class="profile">
                <span class="avatar">A</span> Admin⌄
            </div>
        </header>

        <section class="content narrow">

            <div class="page-heading">

                <div>
                    <h1>
                        Commande #<?= (int)$order['id'] ?>
                    </h1>

                    <p>Informations client et produits commandés.</p>
                </div>

                <a class="btn light" href="orders.php">
                    ← Retour aux commandes
                </a>

            </div>

            <!-- Informations du client -->

            <section class="panel">

                <h2>Informations du client</h2>

                <div class="info-grid">

                    <p>
                        <span class="muted">Nom</span>
                        <b><?= htmlspecialchars($order['client']) ?></b>
                    </p>

                    <p>
                        <span class="muted">E-mail</span>
                        <b><?= htmlspecialchars($order['email']) ?></b>
                    </p>

                    <p>
                        <span class="muted">Date</span>
                        <b>
                            <?= date(
                                'd/m/Y',
                                strtotime($order['date_commande'])
                            ) ?>
                        </b>
                    </p>

                    <p>
                        <span class="muted">Statut</span>
                        <b>
                            <span class="pill <?= $statusClass ?>">
                                <?= htmlspecialchars($order['statut']) ?>
                            </span>
                        </b>
                    </p>

                </div>

            </section>

            <!-- Produits commandés -->

            <section class="panel detail-panel">

                <h2>Produits commandés</h2>

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>Plante</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Sous-total</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($items)): ?>

                                <?php foreach ($items as $item): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars($item['plante']) ?>
                                        </td>

                                        <td>
                                            <?= (int)$item['quantite'] ?>
                                        </td>

                                        <td>
                                            <?= number_format(
                                                (float)$item['prix_unitaire'],
                                                2,
                                                ',',
                                                ' '
                                            ) ?> DH
                                        </td>

                                        <td>
                                            <b>
                                                <?= number_format(
                                                    (float)$item['sous_total'],
                                                    2,
                                                    ',',
                                                    ' '
                                                ) ?> DH
                                            </b>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4">
                                        Aucun produit dans cette commande.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <!-- Total -->

                <div class="total">

                    Total commande

                    <strong>
                        <?= number_format(
                            (float)$total,
                            2,
                            ',',
                            ' '
                        ) ?> DH
                    </strong>

                </div>

            </section>

        </section>

    </main>

</div>

<script src="assets/app.js"></script>

</body>
</html>
