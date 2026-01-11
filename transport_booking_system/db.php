<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "transport_system";

try {
    // Create a new PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

    // Set PDO to throw exceptions on error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // If connection fails, stop script and show error
    die("Connection failed: " . $e->getMessage());
}
?>
