
<?php

require_once __DIR__ . '/src/plant.php';

// Récupération des statistiques SQL
$stats = getDashboardStats();

// Récupération des plantes en stock critique
$criticalPlants = getCriticalPlants();

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FloraDesk Admin — Tableau de bord</title>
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
                <a class="active" href="index.php">▦ Tableau de bord</a>
                <a href="plants.php">🌱 Plantes</a>
                <a href="orders.php">🛒 Commandes</a>
            </nav>

            <a class="logout" href="#">↪ Déconnexion</a>

        </aside>

        <div class="overlay" id="overlay"></div>

        <main class="main">

            <header class="topbar">

                <button class="menu" id="openMenu">☰</button>

                <strong>Tableau de bord</strong>

                <div class="profile">
                    <span class="bell">♧</span>
                    <span class="avatar">A</span> Admin⌄
                </div>

            </header>

            <section class="content">

                <!-- Welcome -->

                <div class="welcome">

                    <div>
                        <h1>Bienvenue sur FloraDesk Admin !</h1>
                        <p>Voici un aperçu de votre pépinière aujourd'hui.</p>
                    </div>

                    <span class="leaf">🌿</span>

                </div>

                <!-- Statistiques -->

                <div class="stats">

                    <article class="stat">
                        <span>🌱</span>

                        <div>
                            <p>Références</p>

                            <h2>
                                <?= (int)$stats['total_references'] ?>
                            </h2>
                        </div>
                    </article>

                    <article class="stat">
                        <span>📦</span>

                        <div>
                            <p>Unités en stock</p>

                            <h2>
                                <?= number_format(
                                    (int)$stats['total_stock'],
                                    0,
                                    ',',
                                    ' '
                                ) ?>
                            </h2>
                        </div>
                    </article>

                    <article class="stat">
                        <span>💰</span>

                        <div>
                            <p>Valeur du stock</p>

                            <h2>
                                <?= number_format(
                                    (float)$stats['valeur_stock'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> DH
                            </h2>
                        </div>
                    </article>

                    <article class="stat">
                        <span>📈</span>

                        <div>
                            <p>Chiffre d'affaires</p>

                            <h2>
                                <?= number_format(
                                    (float)$stats['chiffre_affaires'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> DH
                            </h2>
                        </div>
                    </article>

                </div>

                <!-- Dashboard grid -->

                <div class="dashboard-grid">

                    <!-- Stock critique -->

                    <section class="panel">

                        <div class="panel-head">

                            <h2>⚠ Plantes en stock critique</h2>

                            <a href="plants.php">Voir tout →</a>

                        </div>

                        <?php if (!empty($criticalPlants)): ?>

                            <?php foreach ($criticalPlants as $plant): ?>

                                <div class="alert-row">

                                    <span>
                                        🌿
                                        <?= htmlspecialchars($plant['nom']) ?>
                                    </span>

                                    <b class="danger">
                                        Stock : <?= (int)$plant['stock'] ?>
                                    </b>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p class="muted">
                                Aucune plante en stock critique.
                            </p>

                        <?php endif; ?>

                    </section>

                    <!-- Graphique des ventes -->

                    <section class="panel">

                        <div class="panel-head">

                            <h2>Ventes des 6 derniers mois</h2>

                            <span class="muted">En DH</span>

                        </div>

                        <p class="muted">
                            Le graphique sera disponible après
                            l'ajout de la requête des ventes mensuelles.
                        </p>

                    </section>

                </div>

            </section>

        </main>

    </div>

    <script src="assets/app.js"></script>

</body>

</html>
