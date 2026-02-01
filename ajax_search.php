<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isset($_GET['q'])) {
    $q = trim($_GET['q']);
    
    if (strlen($q) > 0) {
        // Search by title or description
        $stmt = $pdo->prepare("SELECT id, title, release_year FROM movies WHERE title LIKE ? OR description LIKE ? LIMIT 5");
        $term = "%$q%";
        $stmt->execute([$term, $term]);
        $results = $stmt->fetchAll();
        
        echo json_encode($results);
    } else {
        echo json_encode([]);
    }
}
?>
