<?php
/**
 * Database Migration Script
 * Adds profile columns to users table
 */

require_once __DIR__ . '/../config/config.php';

try {
    $db = getDBConnection();
    
    // Check if phone column already exists to prevent errors
    $checkQuery = $db->query("SHOW COLUMNS FROM users LIKE 'phone'");
    $columnExists = $checkQuery->fetch();
    
    if (!$columnExists) {
        $sql = "ALTER TABLE users 
                ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER role,
                ADD COLUMN address TEXT DEFAULT NULL AFTER phone,
                ADD COLUMN ktp_file VARCHAR(255) DEFAULT NULL AFTER address,
                ADD COLUMN sim_file VARCHAR(255) DEFAULT NULL AFTER ktp_file";
        $db->exec($sql);
        echo "Migration successful! Profile columns added to 'users' table.\n";
    } else {
        echo "Migration skipped. Profile columns already exist in 'users' table.\n";
    }
} catch (PDOException $e) {
    die("Migration failed: " . $e->getMessage() . "\n");
}
