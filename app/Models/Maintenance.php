<?php
namespace App\Models;

use App\Core\Model;

class Maintenance extends Model {
    /**
     * Get all maintenance logs with joined car details
     */
    public function getAll($search = '') {
        $sql = "
            SELECT m.*, c.plate_number, cm.brand, cm.model_name as model
            FROM maintenances m
            JOIN cars c ON m.car_id = c.id
            JOIN car_models cm ON c.model_id = cm.id
            WHERE 1=1
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (cm.brand LIKE ? OR cm.model_name LIKE ? OR c.plate_number LIKE ? OR m.type LIKE ?)";
            $searchParam = "%$search%";
            $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
        }

        $sql .= " ORDER BY m.maintenance_date DESC, m.created_at DESC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find maintenance record by ID
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("SELECT * FROM maintenances WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get maintenance records for a specific car
     */
    public function getByCarId($carId) {
        $stmt = $this->db()->prepare("
            SELECT * FROM maintenances 
            WHERE car_id = ? 
            ORDER BY maintenance_date DESC
        ");
        $stmt->execute([$carId]);
        return $stmt->fetchAll();
    }

    /**
     * Insert a new maintenance log
     */
    public function create($carId, $maintenanceDate, $type, $description, $cost) {
        $stmt = $this->db()->prepare("
            INSERT INTO maintenances (car_id, maintenance_date, type, description, cost) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$carId, $maintenanceDate, $type, $description, $cost]);
    }

    /**
     * Update an existing maintenance log
     */
    public function update($id, $carId, $maintenanceDate, $type, $description, $cost) {
        $stmt = $this->db()->prepare("
            UPDATE maintenances 
            SET car_id = ?, maintenance_date = ?, type = ?, description = ?, cost = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$carId, $maintenanceDate, $type, $description, $cost, $id]);
    }

    /**
     * Delete a maintenance log
     */
    public function delete($id) {
        $stmt = $this->db()->prepare("DELETE FROM maintenances WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
