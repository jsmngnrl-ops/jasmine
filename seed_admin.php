<?php
require_once 'config.php';

$name  = 'MindSpace Admin';
$email = 'admin@mindspace.local';
$pass  = 'admin123';  // change after first login

$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
$role = 'admin';
$stmt->bind_param('ssss', $name, $email, $hash, $role);

if ($stmt->execute()) {
    echo "Admin created!<br>Email: $email<br>Password: $pass";
} else {
    echo 'Error: ' . $stmt->error;
}
