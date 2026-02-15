<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    echo "Connected to MySQL successfully.\n";
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS inventra");
    echo "Database 'inventra' checked/created.\n";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
