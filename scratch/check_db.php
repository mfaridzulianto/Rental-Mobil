<?php
require_once __DIR__ . '/../config/database.php';
try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables in database:\n";
    print_r($tables);
    
    foreach ($tables as $table) {
        echo "\nColumns in $table:\n";
        $columns = $pdo->query("DESCRIBE $table")->fetchAll();
        foreach ($columns as $col) {
            echo " - {$col['Field']} ({$col['Type']})\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
