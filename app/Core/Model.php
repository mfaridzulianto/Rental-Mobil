<?php
namespace App\Core;

class Model {
    protected static $db = null;

    /**
     * Set the database connection
     * @param \PDO $pdo
     */
    public static function setDB($pdo) {
        self::$db = $pdo;
    }

    /**
     * Get the database connection
     * @return \PDO
     */
    protected function db() {
        if (self::$db === null) {
            throw new \Exception("Database connection not initialized in Model.");
        }
        return self::$db;
    }
}
?>
