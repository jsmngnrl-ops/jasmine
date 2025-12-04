<?php
require_once 'init.php';
require_login();

$sender_id   = $_SESSION['user_id'];
$receiver_id = intval($_POST['receiver_id'] ?? 0);
$content     = trim($_POST['content'] ?? '');

if ($receiver_id <= 0 || $content === '') {
    $_SESSION['flash'] = 'Receiver and message content are required.';
    header('Location: dashboard.php#messages');
    exit;
}

// Check receiver exists
$stmt = $conn->prepare("SELECT id FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $receiver_id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
    $_SESSION['flash'] = 'Receiver not found.';
    header('Location: dashboard.php#messages');
    exit;
}

$stmt2 = $conn->prepare("INSERT INTO messages (sender_id,receiver_id,content) VALUES (?,?,?)");
$stmt2->bind_param('iis', $sender_id, $receiver_id, $content);

if ($stmt2->execute()) {
    $_SESSION['flash'] = 'Message sent.';
} else {
    $_SESSION['flash'] = 'Error sending message.';
}

header('Location: dashboard.php#messages');
