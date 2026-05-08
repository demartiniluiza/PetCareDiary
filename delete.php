<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$entity = $_POST['entity'] ?? '';
$id = (int) ($_POST['id'] ?? 0);

if ($entity === 'pet') {
    $pet = fetchPet($id);
    if ($pet) {
        if ($pet['photo']) {
            $photoPath = __DIR__ . DIRECTORY_SEPARATOR . $pet['photo'];
            if (is_file($photoPath)) {
                unlink($photoPath);
            }
        }
        $stmt = db()->prepare('DELETE FROM pets WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
    redirect('pets.php');
}

if ($entity === 'activity') {
    $stmt = db()->prepare('DELETE FROM activities WHERE id = :id');
    $stmt->execute(['id' => $id]);
    redirect('activities.php');
}

redirect('index.php');

