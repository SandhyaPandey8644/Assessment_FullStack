<?php
require_once 'includes/db.php';
$stmt = $pdo->query('SELECT title, COUNT(*) as c FROM movies GROUP BY title HAVING c > 1');
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($results);
?>
