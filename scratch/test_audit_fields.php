<?php
/**
 * Test script for Audit & Soft Delete implementation
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/helpers.php';

// Setup autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Pass db connection
\App\Core\Model::setDB($pdo);

// Mock getCurrentUserId function or set session
$_SESSION['user_id'] = 1; // mock active user ID = 1 (Admin)

try {
    echo "Starting audit fields tests...\n";

    $driverModel = new \App\Models\Driver();
    $carModel = new \App\Models\Car();
    $userModel = new \App\Models\User();

    // 1. Test Driver audit creation & soft delete
    echo "\n1. Test Driver Audit fields...\n";
    $driverId = $driverModel->create("Sopir Audit Test", "08111222333", "SIM-AUDIT", "Alamat Audit", 150000);
    echo "Driver created with ID: $driverId\n";

    // Verify created_by is filled
    $rawDriver = $pdo->query("SELECT * FROM drivers WHERE id = $driverId")->fetch();
    echo "Created_by in DB: {$rawDriver['created_by']} (Expected: 1)\n";
    if ($rawDriver['created_by'] != 1) {
        throw new Exception("Driver created_by is not set to 1.");
    }

    // Test Driver update audit
    echo "Updating driver info...\n";
    $driverModel->update($driverId, "Sopir Audit Test (Edited)", "08111222333", "SIM-AUDIT", "Alamat Audit", 160000, "available", null);
    $rawDriver = $pdo->query("SELECT * FROM drivers WHERE id = $driverId")->fetch();
    echo "Updated_by in DB: {$rawDriver['updated_by']} (Expected: 1)\n";
    echo "Updated_at in DB: {$rawDriver['updated_at']}\n";
    if ($rawDriver['updated_by'] != 1) {
        throw new Exception("Driver updated_by is not set to 1.");
    }

    // Test Driver Soft Delete
    echo "Soft deleting driver...\n";
    $driverModel->delete($driverId);

    // Retrieve via Model (should return false/empty as it is soft deleted)
    $driverFromModel = $driverModel->findById($driverId);
    if ($driverFromModel) {
        throw new Exception("Driver was found in findById despite being soft deleted!");
    } else {
        echo "SUCCESS: Driver filtered out from Model findById.\n";
    }

    // Check DB row directly
    $rawDriverAfterDelete = $pdo->query("SELECT * FROM drivers WHERE id = $driverId")->fetch();
    echo "Deleted_by in DB: {$rawDriverAfterDelete['deleted_by']} (Expected: 1)\n";
    echo "Deleted_at in DB: {$rawDriverAfterDelete['deleted_at']}\n";
    if ($rawDriverAfterDelete['deleted_by'] != 1 || empty($rawDriverAfterDelete['deleted_at'])) {
        throw new Exception("Driver soft delete fields not populated correctly.");
    }

    // Cleanup raw row
    $pdo->exec("DELETE FROM drivers WHERE id = $driverId");
    echo "Test Driver Cleanup complete.\n";

    echo "\nAll audit and soft-delete tests PASSED successfully!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    if (isset($driverId)) {
        $pdo->exec("DELETE FROM drivers WHERE id = $driverId");
    }
}
?>
