<?php

require_once __DIR__ . '/src/plant.php';

$plants = getAllPlants();



?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Plantes — FloraDesk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="layout">
        <aside class="sidebar" id="sidebar">
            <div class="brand">🌿 <span>FloraDesk<br><small>ADMIN</small></span><button class="close"
                    id="closeMenu">x</button></div>
            <nav><a href="index.php">▦ Tableau de bord</a><a class="active" href="plants.php">🌱 Plantes</a><a
                    href="orders.php">🛒 Commandes</a></nav><a class="logout" href="#">↪ Déconnexion</a>
        </aside>
        <div class="overlay" id="overlay"></div>
        <main class="main">
            <header class="topbar"><button class="menu" id="openMenu">☰</button><strong>Plantes</strong>
                <div class="profile"><span class="avatar">A</span> Admin⌄</div>
            </header>
            <section class="content">
                <div class="page-heading">
                    <div>
                        <h1>Inventaire des plantes</h1>
                        <p>Gérez les plantes disponibles dans votre pépinière.</p>
                    </div><a class="btn primary" href="plant-form.php">+ Ajouter une plante</a>
                </div>
                <div class="toolbar"><input id="search" placeholder="⌕ Rechercher une plante..."><select id="category">
                        <option value="">Toutes les catégories</option>
                        <option>Ornementale</option>
                        <option>Aromatique</option>
                        <option>Fruitier</option>
                    </select><select>
                        <option>Trier par : Nom</option>
                        <option>Prix croissant</option>
                        <option>Stock croissant</option>
                    </select></div>
                <div class="panel table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Plante</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Stock</th>
                                <th>Seuil</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        
                    <tbody id="plantRows">
                        <?php foreach ($plants as $plant): ?>
                            <tr data-category="<?= htmlspecialchars($plant['categorie']) ?>">
                                <td>
                                    <span class="plant-icon">🌱</span>
                                    <b><?= htmlspecialchars($plant['nom']) ?></b>
                                </td>

                                <td><?= htmlspecialchars($plant['categorie']) ?></td>

                                <td>
                                    <?= number_format($plant['prix_vente'], 2, ',', '.') ?> DH
                                </td>

                                <td><?= htmlspecialchars($plant['stock']) ?></td>

                                <td><?= htmlspecialchars($plant['seuil_alerte']) ?></td>

                                <td>
                                    <?php if ($plant['stock'] <= $plant['seuil_alerte']): ?>
                                        <span class="pill danger">Stock critique</span>
                                    <?php else: ?>
                                        <span class="pill success">En stock</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <a class="action" href="plant-form.php?id=<?= (int) $plant['id'] ?>">✎</a>

                                    <form action="delete-plant.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= (int) $plant['id'] ?>">
                                        <button type="submit" class="action delete"
                                            onclick="return confirm('Voulez-vous vraiment supprimer cette plante ?')">
                                            ♲
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                    </table>
                </div>
                <p class="muted table-foot">Affichage de 1 à 4 plantes</p>
            </section>
        </main>
    </div>
    <script src="assets/app.js"></script>
</body>

</html>