<?php
/**
 * Global Configuration File
 * Car Rental Application
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calculate BASE_URL dynamically
// Detects if project is run in a subfolder (e.g. /RentalMobil) or root (/)
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$baseUrl = str_replace('/index.php', '', $scriptName);
$baseUrl = rtrim($baseUrl, '/');
define('BASE_URL', $baseUrl);

define('APP_NAME', 'Rental Mobil');

// Require DB configuration
require_once __DIR__ . '/database.php';
?>
