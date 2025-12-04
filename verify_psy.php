<?php
require_once 'init.php';
require_role(['admin']);

$id = intval($_GET['id']);

$conn->query("UPDATE psychiatrist_profiles SET is_verified=1 WHERE user_id=$id");

header("Location: dashboard.php#psychs");
exit;
