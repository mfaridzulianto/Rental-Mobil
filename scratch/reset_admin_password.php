<?php
/**
 * Script to reset seed user passwords to predictable values
 */
require_once __DIR__ . '/../config/database.php';

try {
    echo "Resetting user passwords...\n";

    // Hash passwords
    $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
    $staffHash = password_hash('staff123', PASSWORD_DEFAULT);

    // Update Admin
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@gmail.com'");
    $stmt->execute([$adminHash]);
    echo "Successfully set password for admin@gmail.com to: admin123\n";

    // Update Staff
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'staff@gmail.com'");
    $stmt->execute([$staffHash]);
    echo "Successfully set password for staff@gmail.com to: staff123\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
