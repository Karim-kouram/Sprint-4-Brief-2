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

// Récupérer une plante par ID
function getPlantById($id) {
    global $pdo;

    $sql = "SELECT * FROM plantes WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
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