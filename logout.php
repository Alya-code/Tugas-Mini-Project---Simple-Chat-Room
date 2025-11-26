<?php
header('Content-Type: application/json');
include 'login.php';
    $conn->query("UPDATE users SET status='offline' WHERE id=".$user['id']);
?>
