<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/plant.php';
// require_once __DIR__ . '/src/category.php';

// Récupérer les catégories depuis la base de données
$categories = getAllCategories();

// Récupérer les valeurs des filtres
$search = trim($_GET['search'] ?? '');
$categoryId = $_GET['category_id'] ?? '';

// Récupérer les plantes filtrées
$plants = getFilteredPlants($search, $categoryId);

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
                <form method="GET" action="plants.php" class="toolbar">

                    <!-- Recherche par nom -->
                    <input
                        type="search"
                        name="search"
                        placeholder="⌕ Rechercher une plante..."
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <!-- Filtrer par catégorie -->
                    <select name="category_id">

                        <option value="">Toutes les catégories</option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= $category['id'] ?>"
                                <?= $categoryId == $category['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($category['nom']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <button type="submit" class="btn primary">
                        Filtrer
                    </button>

                    <a href="plants.php" class="btn light">
                        Réinitialiser
                    </a>

                </form>
                <div class="panel table-wrap">
                    <?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>

                        <div class="alert success">
                            La plante a été supprimée avec succès.
                        </div>

                    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'ordered'): ?>

                        <div class="alert error">
                            Impossible de supprimer cette plante :
                            elle est déjà associée à une commande.
                        </div>

                    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'notfound'): ?>

                        <div class="alert error">
                            Cette plante n'existe pas.
                        </div>

                    <?php endif; ?>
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

                        <?php if (!empty($plants)): ?>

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
                                        <a class="action" href="plant-form.php?id=<?= (int)$plant['id'] ?>">✎</a>

                                        <form action="delete-plant.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= (int)$plant['id'] ?>">
                                            <button
                                                type="submit"
                                                class="action delete"
                                                onclick="return confirm('Voulez-vous vraiment supprimer cette plante ?')"
                                            >🗑</button>
                                        </form>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" style="text-align:center;">
                                    Aucune plante trouvée.
                                </td>
                            </tr>

                        <?php endif; ?>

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