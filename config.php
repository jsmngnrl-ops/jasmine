<?php
$host = 'localhost';
$db   = 'mindspace_db';
$user = 'root';     // XAMPP default
$pass = '';         // XAMPP default

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
?>
