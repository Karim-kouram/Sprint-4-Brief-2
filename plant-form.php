<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/plant.php';
// require_once __DIR__ . '/src/category.php';

$errors = [];

// Vérifier si on est en mode modification
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$isEdit = $id !== null && $id !== false && $id > 0;

// Valeurs par défaut
$plant = [
    'nom' => '',
    'categorie_id' => '',
    'prix_vente' => '',
    'stock' => '',
    'seuil_alerte' => ''
];

// Récupérer les catégories
$categories = getAllCategories();

// Récupérer la plante à modifier
if ($isEdit) {
    $existingPlant = getPlantById($id);

    if (!$existingPlant) {
        header('Location: plants.php');
        exit;
    }

    $plant = $existingPlant;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $plant['nom'] = trim($_POST['nom'] ?? '');
    $plant['categorie_id'] = $_POST['categorie_id'] ?? '';
    $plant['prix_vente'] = $_POST['prix_vente'] ?? '';
    $plant['stock'] = $_POST['stock'] ?? '';
    $plant['seuil_alerte'] = $_POST['seuil_alerte'] ?? '';

    // Validation du nom
    if (empty($plant['nom'])) {
        $errors['nom'] = "Le nom est obligatoire.";
    } elseif (
        mb_strlen($plant['nom']) < 2 ||
        mb_strlen($plant['nom']) > 100
    ) {
        $errors['nom'] = "Le nom doit contenir entre 2 et 100 caractères.";
    }

    // Validation catégorie
    $categoryIds = array_map(
        'intval',
        array_column($categories, 'id')
    );

    if (
        filter_var($plant['categorie_id'], FILTER_VALIDATE_INT) === false ||
        !in_array((int)$plant['categorie_id'], $categoryIds, true)
    ) {
        $errors['categorie_id'] = "Veuillez choisir une catégorie valide.";
    }

    // Validation prix
    if (
        $plant['prix_vente'] === '' ||
        !is_numeric($plant['prix_vente']) ||
        $plant['prix_vente'] <= 0
    ) {
        $errors['prix_vente'] = "Le prix doit être supérieur à 0.";
    }

    // Validation stock
    if (
        $plant['stock'] === '' ||
        filter_var($plant['stock'], FILTER_VALIDATE_INT) === false ||
        $plant['stock'] < 0
    ) {
        $errors['stock'] = "Le stock doit être un entier positif ou égal à 0.";
    }

    // Validation seuil
    if (
        $plant['seuil_alerte'] === '' ||
        filter_var($plant['seuil_alerte'], FILTER_VALIDATE_INT) === false ||
        $plant['seuil_alerte'] < 0
    ) {
        $errors['seuil_alerte'] = "Le seuil doit être un entier positif ou égal à 0.";
    }

    // Enregistrer si aucune erreur
    if (empty($errors)) {

        if ($isEdit) {

            // Modification
            updatePlant($id, $plant);

        } else {

            // Ajout
            addPlant($plant);

        }

        header('Location: plants.php?success=1');
        exit;
    }
}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $isEdit ? 'Modifier' : 'Ajouter' ?> une plante — FloraDesk</title>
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
            <header class="topbar"><button class="menu" id="openMenu">☰</button><strong>Ajouter une plante</strong>
                <div class="profile"><span class="avatar">A</span> Admin⌄</div>
            </header>
            <section class="content narrow">
                <div class="page-heading">
                    <div>
                        <h1><?= $isEdit ? 'Modifier une plante' : 'Ajouter une plante' ?></h1>
                        <p>Renseignez les informations de la plante.</p>
                    </div><a class="btn light" href="plants.php">← Retour</a>
                </div>
                
            <form class="panel form" id="plantForm" method="POST">

                <h2>Informations de la plante</h2>

                <div class="form-grid">

                    <!-- Nom -->
                    <label>
                        Nom de la plante <em>*</em>
                        <input
                            type="text"
                            name="nom"
                            value="<?= htmlspecialchars($plant['nom']) ?>"
                            minlength="2"
                            maxlength="100"
                            placeholder="Ex. : Lavande"
                        >
                        <small class="error">
                            <?= $errors['nom'] ?? '' ?>
                        </small>
                    </label>

                    <!-- Catégorie -->
                    <label>
                        Catégorie <em>*</em>
                        <select name="categorie_id">
                            <option value="">Choisir une catégorie</option>

                            <?php foreach ($categories as $category): ?>
                                <option
                                    value="<?= $category['id'] ?>"
                                    <?= $plant['categorie_id'] == $category['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($category['nom']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                        <small class="error">
                            <?= $errors['categorie_id'] ?? '' ?>
                        </small>
                    </label>

                    <!-- Prix -->
                    <label>
                        Prix (DH) <em>*</em>
                        <input
                            type="number"
                            name="prix_vente"
                            value="<?= htmlspecialchars((string)$plant['prix_vente']) ?>"
                            min="0.01"
                            step="0.01"
                            placeholder="Ex. : 35.00"
                        >
                        <small class="error">
                            <?= $errors['prix_vente'] ?? '' ?>
                        </small>
                    </label>

                    <!-- Stock -->
                    <label>
                        Stock actuel <em>*</em>
                        <input
                            type="number"
                            name="stock"
                            value="<?= htmlspecialchars((string)$plant['stock']) ?>"
                            min="0"
                            step="1"
                            placeholder="Ex. : 15"
                        >
                        <small class="error">
                            <?= $errors['stock'] ?? '' ?>
                        </small>
                    </label>

                    <!-- Seuil -->
                    <label>
                        Seuil d'alerte <em>*</em>
                        <input
                            type="number"
                            name="seuil_alerte"
                            value="<?= htmlspecialchars((string)$plant['seuil_alerte']) ?>"
                            min="0"
                            step="1"
                            placeholder="Ex. : 5"
                        >
                        <small class="error">
                            <?= $errors['seuil_alerte'] ?? '' ?>
                        </small>
                    </label>

                    <!-- Image -->
                    <label>
                        Image (facultatif)
                        <input
                            type="file"
                            name="image"
                            accept="image/png,image/jpeg"
                        >
                    </label>

                </div>

                <div class="form-actions">
                    <a class="btn light" href="plants.php">Annuler</a>

                    <button class="btn primary" type="submit">
                        ✓ <?= $isEdit ? 'Enregistrer les modifications' : 'Enregistrer' ?>
                    </button>
                </div>

            </form>

            </section>
        </main>
    </div>
    <script src="assets/app.js"></script>
</body>

</html>