<?php
namespace App\Models;

use App\Core\Model;

class Rental extends Model {
    /**
     * Get all rentals for a specific user
     * @param int $userId
     * @return array
     */
    public function getByUserId($userId) {
        $stmt = $this->db()->prepare("
            SELECT r.*, m.brand, m.model_name as model, c.plate_number, m.price_per_day, m.image,
                   d.name as driver_name, d.phone as driver_phone,
                   ret.id as return_id, ret.actual_return_date, ret.end_mileage, ret.fuel_level, ret.condition_desc, ret.total_fine, ret.fine_reason,
                   rv.id as review_id, rv.rating as review_rating, rv.comment as review_comment
            FROM rentals r
            JOIN cars c ON r.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            LEFT JOIN drivers d ON r.driver_id = d.id
            LEFT JOIN returns ret ON ret.rental_id = r.id
            LEFT JOIN reviews rv ON rv.rental_id = r.id
            WHERE r.user_id = ? AND r.deleted_at IS NULL
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Find a rental by its ID and user ID
     * @param int $rentalId
     * @param int $userId
     * @return array|false
     */
    public function findByIdAndUser($rentalId, $userId) {
        $stmt = $this->db()->prepare("SELECT * FROM rentals WHERE id = ? AND user_id = ? AND deleted_at IS NULL");
        $stmt->execute([$rentalId, $userId]);
        return $stmt->fetch();
    }

    /**
     * Find rental by ID (admin/staff use)
     * @param int $id
     * @return array|false
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("
            SELECT r.*, c.id as car_id 
            FROM rentals r 
            JOIN cars c ON r.car_id = c.id 
            WHERE r.id = ? AND r.deleted_at IS NULL
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Check if a car has overlapping rentals for a given date range
     * @param int $carId
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @return int count of overlapping rentals
     */
    public function checkOverlappingRentals($carId, $startDate, $endDate) {
        $stmt = $this->db()->prepare("
            SELECT COUNT(*) as count FROM rentals 
            WHERE car_id = ? 
            AND deleted_at IS NULL
            AND status NOT IN ('cancelled', 'completed')
            AND (
                (start_date BETWEEN ? AND ?) OR 
                (end_date BETWEEN ? AND ?) OR 
                (start_date <= ? AND end_date >= ?)
            )
        ");
        $stmt->execute([$carId, $startDate, $endDate, $startDate, $endDate, $startDate, $endDate]);
        return intval($stmt->fetch()['count'] ?? 0);
    }

    /**
     * Create a new rental request
     */
    public function create($userId, $carId, $startDate, $endDate, $totalPrice, $withDriver = 0, $driverId = null, $driverPrice = 0.00, $promoCode = null, $discountAmount = 0.00) {
        $createdBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            INSERT INTO rentals (user_id, car_id, start_date, end_date, total_price, with_driver, driver_id, driver_price, promo_code, discount_amount, created_by, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        return $stmt->execute([$userId, $carId, $startDate, $endDate, $totalPrice, $withDriver, $driverId, $driverPrice, $promoCode, $discountAmount, $createdBy]);
    }

    /**
     * Cancel an existing pending rental
     * @param int $rentalId
     * @return bool
     */
    public function cancel($rentalId) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("UPDATE rentals SET status = 'cancelled', updated_by = ? WHERE id = ?");
        return $stmt->execute([$updatedBy, $rentalId]);
    }

    /**
     * Get all rentals with user and car joined details and optional filters
     * @param string $search
     * @param string $status
     * @return array
     */
    public function getAllWithDetails($search = '', $status = '') {
        $sql = "
            SELECT r.*, m.brand, m.model_name as model, c.plate_number, m.price_per_day, u.name as user_name, u.email as user_email,
                   d.name as driver_name, d.phone as driver_phone
            FROM rentals r
            JOIN cars c ON r.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            JOIN users u ON r.user_id = u.id
            LEFT JOIN drivers d ON r.driver_id = d.id
            WHERE r.deleted_at IS NULL
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (u.name LIKE ? OR m.brand LIKE ? OR m.model_name LIKE ? OR c.plate_number LIKE ? OR d.name LIKE ?)";
            $searchParam = "%$search%";
            $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam, $searchParam]);
        }

        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Update rental status and toggle car availability inside a transaction
     * @param int $rentalId
     * @param string $newStatus
     * @param int $carId
     * @return bool
     */
    public function updateStatusWithCarUpdate($rentalId, $newStatus, $carId) {
        $pdo = $this->db();
        $pdo->beginTransaction();
        try {
            $updatedBy = \getCurrentUserId();

            // Retrieve driver_id for this rental
            $stmt = $pdo->prepare("SELECT driver_id FROM rentals WHERE id = ?");
            $stmt->execute([$rentalId]);
            $driverId = $stmt->fetchColumn();

            // Update rental status
            $stmt = $pdo->prepare("UPDATE rentals SET status = ?, updated_by = ? WHERE id = ?");
            $stmt->execute([$newStatus, $updatedBy, $rentalId]);

            // Update car status based on rental status
            if ($newStatus === 'approved' || $newStatus === 'ongoing') {
                $stmt = $pdo->prepare("UPDATE cars SET status = 'rented' WHERE id = ?");
                $stmt->execute([$carId]);

                if ($driverId) {
                    $stmt = $pdo->prepare("UPDATE drivers SET status = 'on_trip' WHERE id = ?");
                    $stmt->execute([$driverId]);
                }
            } elseif ($newStatus === 'completed' || $newStatus === 'cancelled') {
                $stmt = $pdo->prepare("UPDATE cars SET status = 'available' WHERE id = ?");
                $stmt->execute([$carId]);

                if ($driverId) {
                    $stmt = $pdo->prepare("UPDATE drivers SET status = 'available' WHERE id = ?");
                    $stmt->execute([$driverId]);
                }
            }

            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    /**
     * Count rentals by their status
     * @param array $statuses
     * @return int
     */
    public function countByStatus(array $statuses) {
        $in = implode(',', array_fill(0, count($statuses), '?'));
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM rentals WHERE status IN ($in) AND deleted_at IS NULL");
        $stmt->execute($statuses);
        return intval($stmt->fetchColumn());
    }

    /**
     * Sum all earnings from completed rentals
     * @return float
     */
    public function sumCompletedEarnings() {
        $stmt = $this->db()->query("SELECT SUM(total_price) FROM rentals WHERE status = 'completed' AND deleted_at IS NULL");
        return floatval($stmt->fetchColumn() ?? 0);
    }

    /**
     * Get recent rental entries
     * @param int $limit
     * @return array
     */
    public function getRecentRentals($limit = 5) {
        $stmt = $this->db()->prepare("
            SELECT r.*, m.brand, m.model_name as model, u.name as user_name
            FROM rentals r
            JOIN cars c ON r.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            JOIN users u ON r.user_id = u.id
            WHERE r.deleted_at IS NULL
            ORDER BY r.created_at DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, intval($limit), \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get report data for completed rentals filtered by month/year
     * @param int|null $month
     * @param int|null $year
     * @return array
     */
    public function getReportData($month = null, $year = null) {
        $sql = "
            SELECT r.*, m.brand, m.model_name as model, c.plate_number, m.price_per_day, u.name as user_name
            FROM rentals r
            JOIN cars c ON r.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            JOIN users u ON r.user_id = u.id
            WHERE r.status = 'completed' AND r.deleted_at IS NULL
        ";
        $params = [];
        if ($month) {
            $sql .= " AND MONTH(r.end_date) = ?";
            $params[] = intval($month);
        }
        if ($year) {
            $sql .= " AND YEAR(r.end_date) = ?";
            $params[] = intval($year);
        }
        $sql .= " ORDER BY r.end_date DESC";
        
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Check if a car has active rentals (pending, approved, ongoing)
     * @param int $carId
     * @return bool
     */
    public function hasActiveRentals($carId) {
        $stmt = $this->db()->prepare("
            SELECT COUNT(*) FROM rentals 
            WHERE car_id = ? AND status IN ('pending', 'approved', 'ongoing') AND deleted_at IS NULL
        ");
        $stmt->execute([$carId]);
        return intval($stmt->fetchColumn()) > 0;
    }

    /**
     * Count all rentals
     * @return int
     */
    public function countAll() {
        $stmt = $this->db()->query("SELECT COUNT(*) FROM rentals WHERE deleted_at IS NULL");
        return intval($stmt->fetchColumn());
    }

    /**
     * Get detailed report for rentals filtered by date range and status
     * @param string $startDate
     * @param string $endDate
     * @param string $status
     * @return array
     */
    public function getDetailedReport($startDate, $endDate, $status = '', $paymentStatus = '', $carId = '') {
        $sql = "
            SELECT r.*, u.name as customer_name, u.email as customer_email, 
                   m.brand, m.model_name as model, c.plate_number, m.price_per_day
            FROM rentals r
            JOIN users u ON r.user_id = u.id
            JOIN cars c ON r.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            WHERE DATE(r.created_at) BETWEEN ? AND ? AND r.deleted_at IS NULL
        ";
        $params = [$startDate, $endDate];

        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        
        if ($paymentStatus) {
            $sql .= " AND r.payment_status = ?";
            $params[] = $paymentStatus;
        }

        if ($carId) {
            $sql .= " AND r.car_id = ?";
            $params[] = $carId;
        }

        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Upload payment proof for a rental
     * @param int $rentalId
     * @param string $imageName
     * @return bool
     */
    public function uploadPaymentProof($rentalId, $imageName) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            UPDATE rentals 
            SET payment_proof = ?, payment_status = 'pending', updated_by = ? 
            WHERE id = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$imageName, $updatedBy, $rentalId]);
    }

    /**
     * Verify payment status and update rental status inside transaction
     * @param int $rentalId
     * @param string $paymentStatus
     * @param string $rentalStatus
     * @param int $carId
     * @return bool
     */
    public function verifyPayment($rentalId, $paymentStatus, $rentalStatus, $carId) {
        $pdo = $this->db();
        $pdo->beginTransaction();
        try {
            $updatedBy = \getCurrentUserId();

            // Retrieve driver_id for this rental
            $stmt = $pdo->prepare("SELECT driver_id FROM rentals WHERE id = ?");
            $stmt->execute([$rentalId]);
            $driverId = $stmt->fetchColumn();

            $stmt = $pdo->prepare("UPDATE rentals SET payment_status = ?, status = ?, updated_by = ? WHERE id = ?");
            $stmt->execute([$paymentStatus, $rentalStatus, $updatedBy, $rentalId]);

            // Update car status based on rental status
            if ($rentalStatus === 'approved' || $rentalStatus === 'ongoing') {
                $stmt = $pdo->prepare("UPDATE cars SET status = 'rented' WHERE id = ?");
                $stmt->execute([$carId]);

                if ($driverId) {
                    $stmt = $pdo->prepare("UPDATE drivers SET status = 'on_trip' WHERE id = ?");
                    $stmt->execute([$driverId]);
                }
            } elseif ($rentalStatus === 'completed' || $rentalStatus === 'cancelled') {
                $stmt = $pdo->prepare("UPDATE cars SET status = 'available' WHERE id = ?");
                $stmt->execute([$carId]);

                if ($driverId) {
                    $stmt = $pdo->prepare("UPDATE drivers SET status = 'available' WHERE id = ?");
                    $stmt->execute([$driverId]);
                }
            }

            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    /**
     * Reject a payment and reset to unpaid
     * @param int $rentalId
     * @return bool
     */
    public function rejectPayment($rentalId) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            UPDATE rentals 
            SET payment_proof = NULL, payment_status = 'unpaid', updated_by = ? 
            WHERE id = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$updatedBy, $rentalId]);
    }

    /**
     * Get monthly rental count and revenue stats for the last N months
     * @param int $monthsCount
     * @return array
     */
    public function getMonthlyStats($monthsCount = 6) {
        $stmt = $this->db()->prepare("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month_key,
                DATE_FORMAT(created_at, '%b %Y') as month_name,
                COUNT(id) as total_rentals,
                SUM(CASE WHEN status = 'completed' THEN total_price ELSE 0 END) as revenue
            FROM rentals
            WHERE deleted_at IS NULL
            GROUP BY month_key, month_name
            ORDER BY month_key DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, intval($monthsCount), \PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll();
        return array_reverse($results); // oldest first for charts
    }

    /**
     * Get all active booked date ranges for a specific car (for availability calendar)
     * @param int $carId
     * @return array  Array of ['start_date' => 'Y-m-d', 'end_date' => 'Y-m-d']
     */
    public function getBookedDateRanges($carId) {
        $stmt = $this->db()->prepare("
            SELECT start_date, end_date
            FROM rentals
            WHERE car_id = ?
              AND status NOT IN ('cancelled', 'completed')
              AND deleted_at IS NULL
            ORDER BY start_date ASC
        ");
        $stmt->execute([$carId]);
        return $stmt->fetchAll();
    }

    /**
     * Soft delete a rental request
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $deletedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("UPDATE rentals SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ? WHERE id = ?");
        return $stmt->execute([$deletedBy, $id]);
    }
}
?>
