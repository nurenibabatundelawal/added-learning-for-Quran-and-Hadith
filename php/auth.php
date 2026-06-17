<?php
// php/auth.php
session_start();

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Log user in (store session)
 */
function login_user($user_id) {
    $_SESSION['user_id'] = $user_id;
}

/**
 * Log out (destroy session)
 */
function logout_user() {
    session_unset();
    session_destroy();
}

/**
 * Redirect user to login if not logged in
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Get current logged-in user data
 */
function current_user() {
    if (!is_logged_in()) return null;

    require_once __DIR__ . '/db_connect.php';

    $stmt = db_prepare("SELECT id, username, email, role FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Check if user is admin
 */
function is_admin() {
    $user = current_user();
    return $user && $user['role'] === 'admin';
}

/**
 * Require admin privilege only
 */
function require_admin() {
    if (!is_logged_in() || !is_admin()) {
        header('Location: /login.php');
        exit;
    }
}
