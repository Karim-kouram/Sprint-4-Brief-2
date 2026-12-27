<?php

require_once __DIR__ . '/src/plant.php';

$orders = getAllOrders();

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Commandes — FloraDesk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="layout">
        <aside class="sidebar" id="sidebar">
            <div class="brand">🌿 <span>FloraDesk<br><small>ADMIN</small></span><button class="close"
                    id="closeMenu">x</button></div>
            <nav><a href="index.php">▦ Tableau de bord</a><a href="plants.php">🌱 Plantes</a><a class="active"
                    href="orders.php">🛒 Commandes</a></nav><a class="logout" href="#">↪ Déconnexion</a>
        </aside>
        <div class="overlay" id="overlay"></div>
        <main class="main">
            <header class="topbar"><button class="menu" id="openMenu">☰</button><strong>Commandes</strong>
                <div class="profile"><span class="avatar">A</span> Admin⌄</div>
            </header>
            <section class="content">
                <div class="page-heading">
                    <div>
                        <h1>Suivi des commandes</h1>
                        <p>Consultez les commandes et leur état de traitement.</p>
                    </div>
                </div>
                <!-- <div class="toolbar"><input placeholder="⌕ Rechercher un client ou un numéro...">
                    <select>
                        <option>Tous les statuts</option>
                        <option>En attente</option>
                        <option>Livrée</option>
                        <option>Annulée</option>
                    </select>
                </div> -->
                <div class="panel table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>N° commande</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Total</th>
                                <th>Détail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orders)): ?>

                                <?php foreach ($orders as $order): ?>

                                    <tr>
                                        <td>#<?= htmlspecialchars($order['commande_id']) ?></td>

                                        <td><?= htmlspecialchars($order['client']) ?></td>

                                        <td>
                                            <?= date('d/m/Y', strtotime($order['date_commande'])) ?>
                                        </td>

                                        <td>
                                            <?php
                                                $statusClass = match ($order['statut']) {
                                                    'livrÃ©e' => 'success',
                                                    'en attente' => 'warning',
                                                    'annulÃ©e' => 'danger',
                                                    default => ''
                                                };
                                            ?>

                                            <span class="pill <?= $statusClass ?>">
                                                <?= htmlspecialchars($order['statut']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <b>
                                                <?= number_format((float)$order['total'], 2, ',', ' ') ?> DH
                                            </b>
                                        </td>

                                        <td>
                                            <a class="action"
                                            href="order-detail.php?id=<?= (int)$order['commande_id'] ?>">
                                                ↗
                                            </a>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6">Aucune commande disponible.</td>
                                </tr>

                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script src="assets/app.js"></script>
</body>

</html>