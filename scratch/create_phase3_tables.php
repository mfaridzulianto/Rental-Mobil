<?php
/**
 * Migration Script: Create promos and maintenances tables, and update rentals table
 */
require_once __DIR__ . '/../config/database.php';

try {
    echo "Starting Phase 3 database migration...\n";

    // 1. Create promos table
    $sqlPromos = "CREATE TABLE IF NOT EXISTS promos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) NOT NULL UNIQUE,
        discount_type ENUM('percentage', 'fixed') NOT NULL,
        discount_value DECIMAL(10,2) NOT NULL,
        min_transaction DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        max_discount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlPromos);
    echo "Created or verified 'promos' table.\n";

    // 2. Create maintenances table
    $sqlMaintenances = "CREATE TABLE IF NOT EXISTS maintenances (
        id INT AUTO_INCREMENT PRIMARY KEY,
        car_id INT NOT NULL,
        maintenance_date DATE NOT NULL,
        type VARCHAR(100) NOT NULL,
        description TEXT NOT NULL,
        cost DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_maintenances_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sqlMaintenances);
    echo "Created or verified 'maintenances' table.\n";

    // 3. Add columns to rentals table
    $stmt = $pdo->query("SHOW COLUMNS FROM rentals");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $hasPromoCode = in_array('promo_code', $columns);
    $hasDiscountAmount = in_array('discount_amount', $columns);

    if (!$hasPromoCode) {
        $pdo->exec("ALTER TABLE rentals ADD COLUMN promo_code VARCHAR(50) DEFAULT NULL AFTER driver_price");
        echo "Added 'promo_code' column to 'rentals'.\n";
    } else {
        echo "'promo_code' column already exists in 'rentals'.\n";
    }

    if (!$hasDiscountAmount) {
        $pdo->exec("ALTER TABLE rentals ADD COLUMN discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER promo_code");
        echo "Added 'discount_amount' column to 'rentals'.\n";
    } else {
        echo "'discount_amount' column already exists in 'rentals'.\n";
    }

    echo "Migration completed successfully!\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
