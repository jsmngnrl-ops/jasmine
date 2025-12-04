<?php
require_once 'init.php';
require_role(['admin']);

$id = intval($_GET['id']);
$action = $_GET['action'];

if ($action === 'deactivate') {
    $conn->query("UPDATE users SET is_active=0 WHERE id=$id");
}
if ($action === 'activate') {
    $conn->query("UPDATE users SET is_active=1 WHERE id=$id");
}

header("Location: dashboard.php#users");
exit;
