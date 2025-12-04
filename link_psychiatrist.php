<?php
require_once 'init.php';
require_role(['user']);

$user_id = $_SESSION['user_id'];
$psy_id = intval($_POST['psychiatrist_id'] ?? 0);

if ($psy_id <= 0) {
    $_SESSION['flash'] = 'Invalid psychiatrist.';
    header('Location: dashboard.php#psy');
    exit;
}

// Remove old active links
$conn->query("UPDATE user_psychiatrist SET status='ended' WHERE user_id = $user_id AND status='active'");

$stmt = $conn->prepare("INSERT INTO user_psychiatrist (user_id,psychiatrist_id,status) VALUES (?,?, 'active')");
$stmt->bind_param('ii', $user_id, $psy_id);

if ($stmt->execute()) {
    $_SESSION['flash'] = 'Psychiatrist linked.';
} else {
    $_SESSION['flash'] = 'Error linking psychiatrist.';
}
header('Location: dashboard.php#psy');
