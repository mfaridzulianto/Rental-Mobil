<?php
/**
 * DB Schema Inspector
 */
require_once __DIR__ . '/../config/database.php';

try {
    echo "Inspecting database tables and columns...\n\n";

    // Get list of all tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($tables as $table) {
        echo "========================================\n";
        echo "Table: $table\n";
        echo "========================================\n";
        
        $stmtCols = $pdo->query("SHOW COLUMNS FROM `$table`");
        $columns = $stmtCols->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($columns as $col) {
            echo sprintf(
                "  - %-20s (%s) %s%s\n",
                $col['Field'],
                $col['Type'],
                $col['Null'] === 'NO' ? 'NOT NULL' : 'NULL',
                $col['Default'] ? " DEFAULT '{$col['Default']}'" : ""
            );
        }
        echo "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
