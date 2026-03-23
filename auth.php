<?php
// auth.php — Include at top of every protected page
if (session_status() === PHP_SESSION_NONE) session_start();

/**
 * Require login — redirect to login if not logged in
 */
function requireLogin() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Require admin — redirect to index if not admin
 */
function requireAdmin() {
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') {
        header('Location: index.php?err=access');
        exit;
    }
}

/**
 * Check if current user is admin
 */
function isAdmin(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Check if logged in
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

/**
 * Get logged-in user's name
 */
function userName(): string {
    return htmlspecialchars($_SESSION['user_name'] ?? 'Guest');
}

/**
 * Get logged-in user's role
 */
function userRole(): string {
    return $_SESSION['user_role'] ?? 'guest';
}
?>