<?php
/**
 * Migration Script: Create returns table
 */
require_once __DIR__ . '/../config/database.php';

try {
    echo "Starting Phase 2 database migration...\n";

    // Create returns table
    $sqlReturns = "CREATE TABLE IF NOT EXISTS returns (
        id INT AUTO_INCREMENT PRIMARY KEY,
        rental_id INT NOT NULL UNIQUE,
        actual_return_date DATE NOT NULL,
        end_mileage INT NOT NULL,
        fuel_level INT NOT NULL, /* Percentage, e.g. 100 = Full, 50 = Half, etc. */
        condition_desc TEXT NOT NULL,
        late_days INT NOT NULL DEFAULT 0,
        late_fine DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        damage_fine DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        fuel_fine DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        total_fine DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        fine_reason TEXT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_returns_rental FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $pdo->exec($sqlReturns);
    echo "Created or verified 'returns' table successfully.\n";
    echo "Migration completed successfully!\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
