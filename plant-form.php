<?php
require_once __DIR__ . '/config.php';

$errors = [];
$success = '';

$nom = '';
$categorie_id = '';
$prix = '';
$stock = '';
$seuil = '';

// Récupérer les catégories
$stmt = $pdo->query("SELECT id, nom FROM categories ORDER BY nom ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $categorie_id = $_POST['categorie_id'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $seuil = $_POST['seuil'] ?? '';

    // Validation du nom
    if (empty($nom)) {
        $errors['nom'] = "Le nom est obligatoire.";
    } elseif (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) {
        $errors['nom'] = "Le nom doit contenir entre 2 et 100 caractères.";
    }

    // Validation catégorie
    $categoryIds = array_column($categories, 'id');

    if (
        $categorie_id === '' ||
        !in_array((int)$categorie_id, $categoryIds)
    ) {
        $errors['categorie_id'] = "Veuillez choisir une catégorie valide.";
    }

    // Validation prix
    if ($prix === '' || !is_numeric($prix) || $prix <= 0) {
        $errors['prix'] = "Le prix doit être supérieur à 0.";
    }

    // Validation stock
    if (
        $stock === '' ||
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        $stock < 0
    ) {
        $errors['stock'] = "Le stock doit être un entier positif ou égal à 0.";
    }

    // Validation seuil
    if (
        $seuil === '' ||
        filter_var($seuil, FILTER_VALIDATE_INT) === false ||
        $seuil < 0
    ) {
        $errors['seuil'] = "Le seuil doit être un entier positif ou égal à 0.";
    }

    // Insertion si aucune erreur
    if (empty($errors)) {

        $sql = "INSERT INTO plantes
                (nom, prix_vente, stock, seuil_alerte, categorie_id)
                VALUES (:nom, :prix, :stock, :seuil, :categorie_id)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'prix' => $prix,
            'stock' => $stock,
            'seuil' => $seuil,
            'categorie_id' => $categorie_id
        ]);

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
    <title>Ajouter une plante — FloraDesk</title>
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
                        <h1>Nouvelle plante</h1>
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
                            value="<?= htmlspecialchars($nom) ?>"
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
                                    <?= $categorie_id == $category['id'] ? 'selected' : '' ?>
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
                            name="prix"
                            value="<?= htmlspecialchars($prix) ?>"
                            min="0.01"
                            step="0.01"
                            placeholder="Ex. : 35.00"
                        >
                        <small class="error">
                            <?= $errors['prix'] ?? '' ?>
                        </small>
                    </label>

                    <!-- Stock -->
                    <label>
                        Stock actuel <em>*</em>
                        <input
                            type="number"
                            name="stock"
                            value="<?= htmlspecialchars($stock) ?>"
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
                            name="seuil"
                            value="<?= htmlspecialchars($seuil) ?>"
                            min="0"
                            step="1"
                            placeholder="Ex. : 5"
                        >
                        <small class="error">
                            <?= $errors['seuil'] ?? '' ?>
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
                        ✓ Enregistrer
                    </button>
                </div>

            </form>

            </section>
        </main>
    </div>
    <script src="assets/app.js"></script>
</body>

</html>