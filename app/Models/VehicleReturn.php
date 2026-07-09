<?php
namespace App\Models;

use App\Core\Model;

class VehicleReturn extends Model {
    /**
     * Get all returns with joined rental, car, and customer details
     * @param string $search
     * @return array
     */
    public function getAll($search = '') {
        $sql = "
            SELECT ret.*, r.start_date, r.end_date, r.total_price, 
                   m.brand, m.model_name as model, c.plate_number, 
                   u.name as user_name, u.email as user_email
            FROM returns ret
            JOIN rentals r ON ret.rental_id = r.id
            JOIN cars c ON r.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            JOIN users u ON r.user_id = u.id
            WHERE 1=1
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (u.name LIKE ? OR m.brand LIKE ? OR m.model_name LIKE ? OR c.plate_number LIKE ?)";
            $searchParam = "%$search%";
            $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
        }

        $sql .= " ORDER BY ret.created_at DESC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find a return record by its ID
     * @param int $id
     * @return array|false
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("SELECT * FROM returns WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Find a return record by rental ID
     * @param int $rentalId
     * @return array|false
     */
    public function findByRentalId($rentalId) {
        $stmt = $this->db()->prepare("SELECT * FROM returns WHERE rental_id = ?");
        $stmt->execute([$rentalId]);
        return $stmt->fetch();
    }

    /**
     * Insert a new return record and complete the rental in a database transaction
     * @return int last inserted return ID
     */
    public function create($rentalId, $actualReturnDate, $endMileage, $fuelLevel, $conditionDesc, $lateDays, $lateFine, $damageFine, $fuelFine, $totalFine, $fineReason) {
        $pdo = $this->db();
        $pdo->beginTransaction();

        try {
            // 1. Insert return record
            $stmt = $pdo->prepare("
                INSERT INTO returns (rental_id, actual_return_date, end_mileage, fuel_level, condition_desc, late_days, late_fine, damage_fine, fuel_fine, total_fine, fine_reason) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$rentalId, $actualReturnDate, $endMileage, $fuelLevel, $conditionDesc, $lateDays, $lateFine, $damageFine, $fuelFine, $totalFine, $fineReason]);
            $returnId = intval($pdo->lastInsertId());

            // 2. Complete rental
            $stmt = $pdo->prepare("UPDATE rentals SET status = 'completed' WHERE id = ?");
            $stmt->execute([$rentalId]);

            // 3. Get car_id and driver_id associated with this rental
            $stmt = $pdo->prepare("SELECT car_id, driver_id FROM rentals WHERE id = ?");
            $stmt->execute([$rentalId]);
            $rental = $stmt->fetch();

            if ($rental) {
                // Make physical car unit available
                $stmt = $pdo->prepare("UPDATE cars SET status = 'available' WHERE id = ?");
                $stmt->execute([$rental['car_id']]);

                // Make driver available if one was assigned
                if ($rental['driver_id']) {
                    $stmt = $pdo->prepare("UPDATE drivers SET status = 'available' WHERE id = ?");
                    $stmt->execute([$rental['driver_id']]);
                }
            }

            $pdo->commit();
            return $returnId;

        } catch (\Exception $e) {
            $pdo->rollBack();
            return 0;
        }
    }
}
?>
