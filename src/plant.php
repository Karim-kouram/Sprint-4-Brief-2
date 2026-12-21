<?php

require_once __DIR__ . '/../config.php';

// Récupérer toutes les plantes
function getAllPlants() {
    global $pdo;

    $sql = "SELECT * FROM plantes ORDER BY nom ASC";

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