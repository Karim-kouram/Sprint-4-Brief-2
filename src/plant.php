<?php

require_once __DIR__ . '/../config.php';

// Récupérer toutes les plantes
function getAllPlants() {
    global $pdo;

    $sql = "
        SELECT 
            plantes.*,
            categories.nom AS categorie
        FROM plantes
        INNER JOIN categories
            ON plantes.categorie_id = categories.id
        ORDER BY plantes.nom ASC
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer toutes les catégories
function getAllCategories() {
    global $pdo;

    $sql = "SELECT * FROM categories ORDER BY nom ASC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer une plante par ID
function getPlantById($id) {
    global $pdo;

    $sql = "SELECT * FROM plantes WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Modifier une plante
function updatePlant($id, $data) {
    global $pdo;

    $sql = "
        UPDATE plantes
        SET
            nom = :nom,
            prix_vente = :prix,
            stock = :stock,
            seuil_alerte = :seuil,
            categorie_id = :categorie_id
        WHERE id = :id
    ";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'nom' => $data['nom'],
        'prix' => $data['prix_vente'],
        'stock' => $data['stock'],
        'seuil' => $data['seuil_alerte'],
        'categorie_id' => $data['categorie_id'],
        'id' => $id
    ]);
}

// Rechercher une plante par la première lettre de son nom
function getPlantByName($letter) {
    global $pdo;

    $sql = "SELECT * FROM plantes 
            WHERE nom LIKE :letter
            ORDER BY nom ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'letter' => $letter . '%'
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Ajouter une plante
function addPlant($data) {
    global $pdo;

    $sql = "INSERT INTO plantes 
            (nom, prix_vente, stock, seuil_alerte, categorie_id)
            VALUES (:nom, :prix, :stock, :seuil, :categorie)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'nom' => $data['nom'],
        'prix' => $data['prix_vente'],
        'stock' => $data['stock'],
        'seuil' => $data['seuil_alerte'],
        'categorie' => $data['categorie_id']
    ]);
}

// Filtrer et rechercher les plantes
function getFilteredPlants($search = '', $categoryId = '') {
    global $pdo;

    $sql = "
        SELECT 
            p.*,
            c.nom AS categorie
        FROM plantes p
        INNER JOIN categories c ON p.categorie_id = c.id
        WHERE 1=1
    ";

    $params = [];

    // Filtrer par catégorie
    if (!empty($categoryId)) {
        $sql .= " AND p.categorie_id = :category_id";
        $params['category_id'] = $categoryId;
    }

    // Rechercher par nom
    if (!empty($search)) {
        $sql .= " AND p.nom LIKE :search";
        $params['search'] = '%' . $search . '%';
    }

    $sql .= " ORDER BY p.nom ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Vérifier si une plante a déjà été commandée
function isPlantOrdered($id) {
    global $pdo;

    $sql = "SELECT COUNT(*)
            FROM commande_plante
            WHERE plante_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetchColumn() > 0;
}

// Supprimer une plante par ID
function deletePlantById($id) {
    global $pdo;

    // Refuser si la plante a déjà été commandée
    if (isPlantOrdered($id)) {
        return false;
    }

    $sql = "DELETE FROM plantes WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}



// Récupérer toutes les commandes
function getAllOrders() {
    global $pdo;

    $sql = "
        SELECT
            c.id AS commande_id,
            cl.nom AS client,
            c.date_commande,
            c.statut,
            SUM(cp.quantite * p.prix_vente) AS total
        FROM commandes c
        INNER JOIN clients cl
            ON c.client_id = cl.id
        INNER JOIN commande_plante cp
            ON c.id = cp.commande_id
        INNER JOIN plantes p
            ON cp.plante_id = p.id
        GROUP BY
            c.id,
            cl.nom,
            c.date_commande,
            c.statut
        ORDER BY c.date_commande DESC
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




// Récupérer une commande avec les informations du client
function getOrderById($id) {
    global $pdo;

    $sql = "
        SELECT
            co.id,
            co.date_commande,
            co.statut,
            cl.nom AS client,
            cl.email,
            cl.telephone,
            cl.ville
        FROM commandes co
        INNER JOIN clients cl
            ON co.client_id = cl.id
        WHERE co.id = ?
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// Récupérer les plantes d'une commande
function getOrderItems($orderId) {
    global $pdo;

    $sql = "
        SELECT
            p.nom AS plante,
            cp.quantite,
            cp.prix_unitaire,
            (cp.quantite * cp.prix_unitaire) AS sous_total
        FROM commande_plante cp
        INNER JOIN plantes p
            ON cp.plante_id = p.id
        WHERE cp.commande_id = ?
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$orderId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Calculer le total de la commande en SQL
function getOrderTotal($orderId) {
    global $pdo;

    $sql = "
        SELECT SUM(quantite * prix_unitaire)
        FROM commande_plante
        WHERE commande_id = ?
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$orderId]);

    return $stmt->fetchColumn() ?? 0;
}





function getDashboardStats() {
    global $pdo;

    $sql = "
        SELECT
            (SELECT COUNT(*)
             FROM plantes) AS total_references,

            (SELECT COALESCE(SUM(stock), 0)
             FROM plantes) AS total_stock,

            (SELECT COALESCE(SUM(prix_vente * stock), 0)
             FROM plantes) AS valeur_stock,

            (
                SELECT COALESCE(SUM(cp.quantite * cp.prix_unitaire), 0)
                FROM commandes c
                INNER JOIN commande_plante cp
                    ON c.id = cp.commande_id
                WHERE c.statut = 'livrée'
            ) AS chiffre_affaires
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function getCriticalPlants() {
    global $pdo;

    $sql = "
        SELECT
            id,
            nom,
            stock,
            seuil_alerte
        FROM plantes
        WHERE stock <= seuil_alerte
        ORDER BY stock ASC
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
