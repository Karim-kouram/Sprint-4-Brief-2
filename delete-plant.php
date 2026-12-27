<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/plant.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: plants.php');
    exit;
}
// $id = $_POST['id'] ?? null;

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: plants.php?error=invalid');
    exit;
}

try {

    $deleted = deletePlantById($id);

    if ($deleted) {
        header('Location: plants.php?success=deleted');
    } else {
        header('Location: plants.php?error=notfound');
    }

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        header('Location: plants.php?error=ordered');
    } else {
        throw $e;
    }

}

exit;

