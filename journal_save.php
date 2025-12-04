<?php
require_once 'init.php';
require_role(['user']);

$user_id = $_SESSION['user_id'];

$title = trim($_POST['title'] ?? '');
$mood_label = trim($_POST['mood_label'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($content === '' || $mood_label === '') {
    $_SESSION['flash'] = 'Mood and content are required.';
    header('Location: dashboard.php#journal');
    exit;
}

$stmt = $conn->prepare("INSERT INTO journal_entries (user_id, title, content, mood_label) VALUES (?,?,?,?)");
$stmt->bind_param('isss', $user_id, $title, $content, $mood_label);

if ($stmt->execute()) {
    $_SESSION['flash'] = 'Journal saved.';
} else {
    $_SESSION['flash'] = 'Error saving journal.';
}
header('Location: dashboard.php#journal');
