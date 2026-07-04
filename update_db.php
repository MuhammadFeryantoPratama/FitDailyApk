<?php

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP/Laragon empty password
$db   = 'fitdaily_db';

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error . "\n");
}

// Check if 'status' column exists in 'users'
$result = $mysqli->query("SHOW COLUMNS FROM users LIKE 'status'");

if ($result->num_rows == 0) {
    if ($mysqli->query("ALTER TABLE users ADD COLUMN status ENUM('Active', 'Inactive') DEFAULT 'Active'")) {
        echo "Successfully added 'status' column to 'users' table.\n";
    } else {
        echo "Error adding column: " . $mysqli->error . "\n";
    }
} else {
    echo "Column 'status' already exists in 'users' table.\n";
}

$mysqli->close();
