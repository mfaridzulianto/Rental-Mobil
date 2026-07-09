<?php
/**
 * Migration Script: Create drivers table and update rentals table
 */
require_once __DIR__ . '/../config/database.php';

try {
    echo "Starting Phase 1 database migration...\n";

    // 1. Create drivers table
    $sqlDrivers = "CREATE TABLE IF NOT EXISTS drivers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        license_number VARCHAR(50) NOT NULL,
        address TEXT NOT NULL,
        photo VARCHAR(255) DEFAULT NULL,
        daily_rate DECIMAL(10,2) NOT NULL,
        status ENUM('available', 'on_trip', 'off_duty', 'cuti') NOT NULL DEFAULT 'available',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlDrivers);
    echo "Created or verified 'drivers' table.\n";

    // 2. Add columns to rentals table
    $stmt = $pdo->query("SHOW COLUMNS FROM rentals");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $hasWithDriver = in_array('with_driver', $columns);
    $hasDriverId = in_array('driver_id', $columns);
    $hasDriverPrice = in_array('driver_price', $columns);

    if (!$hasWithDriver) {
        $pdo->exec("ALTER TABLE rentals ADD COLUMN with_driver TINYINT(1) NOT NULL DEFAULT 0 AFTER total_price");
        echo "Added 'with_driver' column to 'rentals'.\n";
    } else {
        echo "'with_driver' column already exists in 'rentals'.\n";
    }

    if (!$hasDriverId) {
        $pdo->exec("ALTER TABLE rentals ADD COLUMN driver_id INT DEFAULT NULL AFTER with_driver");
        // Add foreign key constraint
        $pdo->exec("ALTER TABLE rentals ADD CONSTRAINT fk_rentals_driver FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE SET NULL");
        echo "Added 'driver_id' column and constraint to 'rentals'.\n";
    } else {
        echo "'driver_id' column already exists in 'rentals'.\n";
    }

    if (!$hasDriverPrice) {
        $pdo->exec("ALTER TABLE rentals ADD COLUMN driver_price DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER driver_id");
        echo "Added 'driver_price' column to 'rentals'.\n";
    } else {
        echo "'driver_price' column already exists in 'rentals'.\n";
    }

    echo "Migration completed successfully!\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
