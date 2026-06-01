<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ito_hub;user=root;password=');
    echo 'Connected';
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
?>