<?php
/**
 * Migration Script: Add payment columns to rentals table
 */
require_once __DIR__ . '/../config/database.php';

try {
    echo "Starting migration...\n";

    // Check if columns already exist
    $stmt = $pdo->query("SHOW COLUMNS FROM rentals");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $hasProof = in_array('payment_proof', $columns);
    $hasStatus = in_array('payment_status', $columns);

    if (!$hasProof) {
        $pdo->exec("ALTER TABLE rentals ADD COLUMN payment_proof VARCHAR(255) DEFAULT NULL AFTER total_price");
        echo "Added 'payment_proof' column.\n";
    } else {
        echo "'payment_proof' column already exists.\n";
    }

    if (!$hasStatus) {
        $pdo->exec("ALTER TABLE rentals ADD COLUMN payment_status ENUM('unpaid', 'pending', 'paid') NOT NULL DEFAULT 'unpaid' AFTER payment_proof");
        echo "Added 'payment_status' column.\n";
    } else {
        echo "'payment_status' column already exists.\n";
    }

    echo "Migration completed successfully!\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
