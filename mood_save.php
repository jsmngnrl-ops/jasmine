<?php
require_once 'init.php';
require_role(['user']);

$user_id = $_SESSION['user_id'];

$mood = trim($_POST['mood'] ?? '');
$intensity = intval($_POST['intensity'] ?? 0);
$note = trim($_POST['note'] ?? '');

if ($mood === '') {
    $_SESSION['flash'] = 'Mood is required.';
    header('Location: dashboard.php#mood');
    exit;
}

$stmt = $conn->prepare("INSERT INTO mood_logs (user_id,mood,intensity,note) VALUES (?,?,?,?)");
$stmt->bind_param('isis', $user_id, $mood, $intensity, $note);

if ($stmt->execute()) {
    $_SESSION['flash'] = 'Mood logged.';
} else {
    $_SESSION['flash'] = 'Error logging mood.';
}
header('Location: dashboard.php#mood');
