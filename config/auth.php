<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function check_role($required_role, $path_prefix = '../') {
    if (!isset($_SESSION['user_id'])) { header("Location: " . $path_prefix . "login.php"); exit(); }
    if ($_SESSION['role'] !== $required_role) { header("Location: " . $path_prefix . "unauthorized.php"); exit(); }
}
function restrict_logged_in($path_prefix = '') {
    if (isset($_SESSION['user_id'])) { header("Location: " . $path_prefix . $_SESSION['role'] . "/dashboard.php"); exit(); }
}
function require_logged_in($path_prefix = '') {
    if (!isset($_SESSION['user_id'])) { header("Location: " . $path_prefix . "login.php"); exit(); }
}
function allow_only_farmers_and_guests($path_prefix = '../') {
    if (isset($_SESSION['user_id']) && $_SESSION['role'] !== 'farmer') { header("Location: " . $path_prefix . "unauthorized.php"); exit(); }
}
?>