<?php
/**
 * Migration Script: Add audit and soft delete columns to crucial tables (users, cars, drivers, rentals)
 */
require_once __DIR__ . '/../config/database.php';

try {
    echo "Starting audit fields database migration...\n";

    $tables = ['users', 'cars', 'drivers', 'rentals'];

    foreach ($tables as $table) {
        echo "Updating table: $table...\n";
        
        // Check existing columns to avoid duplicate column errors
        $stmt = $pdo->query("SHOW COLUMNS FROM `$table`");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $alterQueries = [];

        if (!in_array('updated_at', $columns)) {
            $alterQueries[] = "ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at";
        }
        if (!in_array('deleted_at', $columns)) {
            $alterQueries[] = "ADD COLUMN deleted_at TIMESTAMP NULL DEFAULT NULL AFTER updated_at";
        }
        if (!in_array('created_by', $columns)) {
            $alterQueries[] = "ADD COLUMN created_by INT NULL DEFAULT NULL AFTER deleted_at";
        }
        if (!in_array('updated_by', $columns)) {
            $alterQueries[] = "ADD COLUMN updated_by INT NULL DEFAULT NULL AFTER created_by";
        }
        if (!in_array('deleted_by', $columns)) {
            $alterQueries[] = "ADD COLUMN deleted_by INT NULL DEFAULT NULL AFTER updated_by";
        }

        if (!empty($alterQueries)) {
            $sql = "ALTER TABLE `$table` " . implode(', ', $alterQueries);
            $pdo->exec($sql);
            echo "Successfully updated table '$table'.\n";

            // Add Foreign Keys constraints for created_by, updated_by, deleted_by referencing users(id)
            try {
                // created_by FK
                $pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `fk_{$table}_created_by` FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL");
                // updated_by FK
                $pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `fk_{$table}_updated_by` FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL");
                // deleted_by FK
                $pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `fk_{$table}_deleted_by` FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL");
                echo "Successfully added FK constraints for table '$table'.\n";
            } catch (PDOException $exFk) {
                echo "Warning (FK Constraints): " . $exFk->getMessage() . "\n";
            }
        } else {
            echo "Table '$table' already has all audit columns. Skipped.\n";
        }
    }

    echo "Migration completed successfully!\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
