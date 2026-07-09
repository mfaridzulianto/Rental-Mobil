<?php
namespace App\Models;

use App\Core\Model;

class Car extends Model {
    /**
     * Get all available cars with optional filters (joining with car_models)
     * @param string $search brand or model search query
     * @param float|null $minPrice minimum price per day
     * @param float|null $maxPrice maximum price per day
     * @return array
     */
    public function getAvailableCars($search = '', $minPrice = null, $maxPrice = null, $transmission = '', $seats = '', $fuelType = '') {
        $sql = "
            SELECT c.*, m.brand, m.model_name as model, m.price_per_day, m.image, m.transmission, m.seats, m.fuel_type
            FROM cars c
            JOIN car_models m ON c.model_id = m.id
            WHERE c.status = 'available' AND c.deleted_at IS NULL
        ";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (m.brand LIKE ? OR m.model_name LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        if ($minPrice !== null && $minPrice !== '') {
            $sql .= " AND m.price_per_day >= ?";
            $params[] = floatval($minPrice);
        }

        if ($maxPrice !== null && $maxPrice !== '') {
            $sql .= " AND m.price_per_day <= ?";
            $params[] = floatval($maxPrice);
        }

        if (!empty($transmission)) {
            $sql .= " AND m.transmission = ?";
            $params[] = $transmission;
        }

        if ($seats !== '' && $seats !== null) {
            $sql .= " AND m.seats = ?";
            $params[] = intval($seats);
        }

        if (!empty($fuelType)) {
            $sql .= " AND m.fuel_type = ?";
            $params[] = $fuelType;
        }

        $sql .= " ORDER BY m.brand, m.model_name";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get distinct fuel types from available cars
     * @return array
     */
    public function getDistinctFuelTypes() {
        $stmt = $this->db()->query("
            SELECT DISTINCT m.fuel_type 
            FROM car_models m 
            JOIN cars c ON c.model_id = m.id 
            WHERE c.status = 'available' AND c.deleted_at IS NULL 
            ORDER BY m.fuel_type
        ");
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    /**
     * Get distinct seat counts from available cars
     * @return array
     */
    public function getDistinctSeats() {
        $stmt = $this->db()->query("
            SELECT DISTINCT m.seats 
            FROM car_models m 
            JOIN cars c ON c.model_id = m.id 
            WHERE c.status = 'available' AND c.deleted_at IS NULL 
            ORDER BY m.seats
        ");
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    /**
     * Find a car by its primary key ID (joining with car_models)
     * @param int $id
     * @return array|false
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("
            SELECT c.*, m.brand, m.model_name as model, m.price_per_day, m.image, m.transmission, m.seats, m.fuel_type, c.model_id
            FROM cars c
            JOIN car_models m ON c.model_id = m.id
            WHERE c.id = ? AND c.deleted_at IS NULL
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get all cars with optional search & status filters (joining with car_models)
     * @param string $search
     * @param string $status
     * @return array
     */
    public function getAll($search = '', $status = '') {
        $sql = "
            SELECT c.*, m.brand, m.model_name as model, m.price_per_day, m.image, m.transmission, m.seats, m.fuel_type
            FROM cars c
            JOIN car_models m ON c.model_id = m.id
            WHERE c.deleted_at IS NULL
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (m.brand LIKE ? OR m.model_name LIKE ? OR c.plate_number LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        if ($status) {
            $sql .= " AND c.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY c.created_at DESC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Insert a physical car linked to a model
     * @param int $modelId
     * @param string $plateNumber
     * @param string $status
     * @return bool
     */
    public function create($modelId, $plateNumber, $status = 'available') {
        $createdBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            INSERT INTO cars (model_id, plate_number, status, created_by) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$modelId, $plateNumber, $status, $createdBy]);
    }

    /**
     * Update a physical car mapping
     * @param int $id
     * @param int $modelId
     * @param string $plateNumber
     * @param string $status
     * @return bool
     */
    public function update($id, $modelId, $plateNumber, $status) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            UPDATE cars 
            SET model_id = ?, plate_number = ?, status = ?, updated_by = ? 
            WHERE id = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$modelId, $plateNumber, $status, $updatedBy, $id]);
    }

    /**
     * Delete a physical car (soft delete)
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $deletedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("UPDATE cars SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ? WHERE id = ?");
        return $stmt->execute([$deletedBy, $id]);
    }

    /**
     * Count all cars in the database
     * @return int
     */
    public function countAll() {
        $stmt = $this->db()->query("SELECT COUNT(*) FROM cars WHERE deleted_at IS NULL");
        return intval($stmt->fetchColumn());
    }

    /**
     * Find a car by its plate number, optionally excluding a specific ID
     * @param string $plateNumber
     * @param int $excludeId
     * @return array|false
     */
    public function findByPlateNumber($plateNumber, $excludeId = 0) {
        if ($excludeId > 0) {
            $stmt = $this->db()->prepare("SELECT * FROM cars WHERE plate_number = ? AND id != ? AND deleted_at IS NULL");
            $excludeIdParam = $excludeId;
            $stmt->execute([$plateNumber, $excludeIdParam]);
        } else {
            $stmt = $this->db()->prepare("SELECT * FROM cars WHERE plate_number = ? AND deleted_at IS NULL");
            $stmt->execute([$plateNumber]);
        }
        return $stmt->fetch();
    }
}
?>
