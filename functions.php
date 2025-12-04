<?php

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }
}

function require_role($roles = []) {
    if (!is_logged_in() || !in_array($_SESSION['role'], (array)$roles)) {
        header('Location: dashboard.php');
        exit;
    }
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
