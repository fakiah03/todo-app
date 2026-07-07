<?php
$host = 'localhost';
$port = '3307';       // <-- Added your custom port here
$dbname = 'todo_app'; // Make sure this matches your actual database name in Laragon
$username = 'root';   // Default Laragon username
$password = '';       // Default Laragon password (leave empty unless you set one)

try {
    // We explicitly tell PDO to look at port 3307 now
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set PDO to throw exceptions on errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    // If connection fails, stop everything and show the error
    die("Database connection failed: " . $e->getMessage());
}
?>