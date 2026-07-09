<?php
namespace App\Models;

use App\Core\Model;

class Driver extends Model {
    /**
     * Get all drivers with search and status filtering
     * @param string $search
     * @param string $status
     * @return array
     */
    public function getAll($search = '', $status = '') {
        $sql = "SELECT * FROM drivers WHERE deleted_at IS NULL";
        $params = [];

        if ($search) {
            $sql .= " AND (name LIKE ? OR phone LIKE ? OR license_number LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY name ASC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get active (available) drivers
     * @return array
     */
    public function getActive() {
        $stmt = $this->db()->query("SELECT * FROM drivers WHERE status = 'available' AND deleted_at IS NULL ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    /**
     * Find a driver by ID
     * @param int $id
     * @return array|false
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("SELECT * FROM drivers WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Insert a new driver
     * @return int last inserted driver ID
     */
    public function create($name, $phone, $licenseNumber, $address, $dailyRate, $status = 'available', $photo = null) {
        $createdBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            INSERT INTO drivers (name, phone, license_number, address, daily_rate, status, photo, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $phone, $licenseNumber, $address, $dailyRate, $status, $photo, $createdBy]);
        return intval($this->db()->lastInsertId());
    }

    /**
     * Update an existing driver
     * @return bool
     */
    public function update($id, $name, $phone, $licenseNumber, $address, $dailyRate, $status, $photo) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            UPDATE drivers 
            SET name = ?, phone = ?, license_number = ?, address = ?, daily_rate = ?, status = ?, photo = ?, updated_by = ? 
            WHERE id = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$name, $phone, $licenseNumber, $address, $dailyRate, $status, $photo, $updatedBy, $id]);
    }

    /**
     * Delete a driver (soft delete)
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $deletedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("UPDATE drivers SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ? WHERE id = ?");
        return $stmt->execute([$deletedBy, $id]);
    }

    /**
     * Get drivers that are available for a given date range (no overlapping rentals)
     * @param string $startDate (YYYY-MM-DD)
     * @param string $endDate (YYYY-MM-DD)
     * @return array
     */
    public function getAvailableDriversForDates($startDate, $endDate) {
        $sql = "SELECT * FROM drivers 
                WHERE status = 'available' 
                AND deleted_at IS NULL
                AND id NOT IN (
                    SELECT DISTINCT driver_id FROM rentals 
                    WHERE driver_id IS NOT NULL 
                    AND status IN ('pending', 'approved', 'ongoing') 
                    AND (start_date <= ? AND end_date >= ?)
                )
                ORDER BY name ASC";
        
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$endDate, $startDate]);
        return $stmt->fetchAll();
    }

    /**
     * Count all drivers
     * @return int
     */
    public function countAll() {
        $stmt = $this->db()->query("SELECT COUNT(*) FROM drivers WHERE deleted_at IS NULL");
        return intval($stmt->fetchColumn());
    }

    /**
     * Check if a driver has active rentals (approved/ongoing)
     * @param int $driverId
     * @return bool
     */
    public function hasActiveRentals($driverId) {
        $stmt = $this->db()->prepare("
            SELECT COUNT(*) FROM rentals 
            WHERE driver_id = ? AND status IN ('pending', 'approved', 'ongoing') AND deleted_at IS NULL
        ");
        $stmt->execute([$driverId]);
        return intval($stmt->fetchColumn()) > 0;
    }
}
?>
