<?php
require_once 'init.php';
require_role(['user']);

$user_id = $_SESSION['user_id'];

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$target_date = $_POST['target_date'] ?? null;

if ($title === '') {
    $_SESSION['flash'] = 'Goal title is required.';
    header('Location: dashboard.php#goals');
    exit;
}

$stmt = $conn->prepare("INSERT INTO goals (user_id,title,description,target_date) VALUES (?,?,?,?)");
$stmt->bind_param('isss', $user_id, $title, $description, $target_date);

if ($stmt->execute()) {
    $_SESSION['flash'] = 'Goal added.';
} else {
    $_SESSION['flash'] = 'Error adding goal.';
}
header('Location: dashboard.php#goals');
