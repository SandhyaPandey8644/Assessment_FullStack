<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("DELETE FROM cast_members WHERE id = ?");
    $stmt->execute([$id]);
}

redirect_to('cast_list.php');
?>
