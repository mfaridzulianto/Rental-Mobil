<?php
/**
 * Authentication Check Helper
 * Car Rental Application
 * 
 * Include this file to protect pages that require authentication
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && 
           isset($_SESSION['user_role']) && 
           in_array($_SESSION['user_role'], ['admin', 'staff', 'customer']);
}

/**
 * Check if current user has specific role
 * @param string|array $roles
 * @return bool
 */
function hasRole($roles) {
    if (!isLoggedIn()) return false;
    
    $userRole = $_SESSION['user_role'] ?? '';
    
    if (is_string($roles)) {
        return $userRole === $roles;
    }
    
    return in_array($userRole, $roles);
}

/**
 * Require login - redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "/login");
        exit();
    }
}

/**
 * Require specific role - redirect if not authorized
 * @param string|array $roles
 */
function requireRole($roles) {
    requireLogin();
    
    if (!hasRole($roles)) {
        $_SESSION['error'] = "Access denied. You don't have permission to access this page.";
        header("Location: " . BASE_URL . "/");
        exit();
    }
}

/**
 * Get current user ID
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 * @return string|null
 */
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Get current user name
 * @return string|null
 */
function getCurrentUserName() {
    return $_SESSION['user_name'] ?? null;
}

/**
 * Set flash message
 * @param string $type (success, error, warning, info)
 * @param string $message
 */
function setFlashMessage($type, $message) {
    $_SESSION[$type] = $message;
}

/**
 * Get and clear flash message
 * @param string $type
 * @return string|null
 */
function getFlashMessage($type) {
    $message = $_SESSION[$type] ?? null;
    unset($_SESSION[$type]);
    return $message;
}
?>
