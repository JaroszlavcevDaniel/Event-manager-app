<?php
$host = "localhost";
$db_name = "EVENT_SYSTEM";
$username = "root";     
$password = "";          
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
];

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password, $options);
} catch(PDOException $e) {
    echo "Connection error: " . $e->getMessage();
    exit();
}
?>