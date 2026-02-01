<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Check if used in movies (optional but good practice)
    // For now we just delete (cascade or set null handled by DB schema if we set FK constraints)
    // Our schema used ON DELETE SET NULL for movies.genre_id

    $stmt = $pdo->prepare("DELETE FROM genres WHERE id = ?");
    $stmt->execute([$id]);
}

redirect_to('genre_list.php');
?>
