<?php
$host = '127.0.0.1';
$db   = 'fitdaily_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    
    echo "USERS:\n";
    $stmtUser = $pdo->query('SELECT id, nama, email FROM users');
    print_r($stmtUser->fetchAll(PDO::FETCH_ASSOC));
    
    echo "\nWORKOUTS:\n";
    $stmt = $pdo->query('SELECT * FROM workouts');
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
