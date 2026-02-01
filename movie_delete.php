<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get image to delete
    $stmt = $pdo->prepare("SELECT poster_image FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    $movie = $stmt->fetch();
    
    if ($movie && $movie['poster_image']) {
        $path = 'assets/uploads/' . $movie['poster_image'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$id]);
}

redirect_to('index.php');
?>
