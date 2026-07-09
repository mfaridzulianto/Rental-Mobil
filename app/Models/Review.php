<?php
namespace App\Models;

use App\Core\Model;

class Review extends Model {

    /**
     * Create a new review
     */
    public function create($rentalId, $userId, $carId, $rating, $comment) {
        $stmt = $this->db()->prepare("
            INSERT INTO reviews (rental_id, user_id, car_id, rating, comment)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$rentalId, $userId, $carId, intval($rating), trim($comment)]);
    }

    /**
     * Check if a review already exists for a rental
     */
    public function findByRentalId($rentalId) {
        $stmt = $this->db()->prepare("SELECT * FROM reviews WHERE rental_id = ?");
        $stmt->execute([$rentalId]);
        return $stmt->fetch();
    }

    /**
     * Get all reviews for a specific car (for car detail page)
     */
    public function getByCarId($carId) {
        $stmt = $this->db()->prepare("
            SELECT rv.*, u.name as reviewer_name, u.created_at as user_joined
            FROM reviews rv
            JOIN users u ON rv.user_id = u.id
            WHERE rv.car_id = ?
            ORDER BY rv.created_at DESC
        ");
        $stmt->execute([$carId]);
        return $stmt->fetchAll();
    }

    /**
     * Get average rating for a specific car
     * Returns ['avg_rating' => float, 'total_reviews' => int]
     */
    public function getCarStats($carId) {
        $stmt = $this->db()->prepare("
            SELECT ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as total_reviews
            FROM reviews WHERE car_id = ?
        ");
        $stmt->execute([$carId]);
        return $stmt->fetch();
    }

    /**
     * Get all reviews with details (for admin)
     */
    public function getAllWithDetails($search = '') {
        $sql = "
            SELECT rv.*, u.name as reviewer_name, u.email as reviewer_email,
                   m.brand, m.model_name as model, c.plate_number
            FROM reviews rv
            JOIN users u ON rv.user_id = u.id
            JOIN cars c ON rv.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
        ";
        $params = [];
        if ($search) {
            $sql .= " WHERE (u.name LIKE ? OR m.brand LIKE ? OR m.model_name LIKE ?)";
            $s = "%$search%";
            $params = [$s, $s, $s];
        }
        $sql .= " ORDER BY rv.created_at DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Count all reviews
     */
    public function countAll() {
        $stmt = $this->db()->query("SELECT COUNT(*) FROM reviews");
        return intval($stmt->fetchColumn());
    }

    /**
     * Get reviews written by a specific user
     */
    public function getByUserId($userId) {
        $stmt = $this->db()->prepare("
            SELECT rv.*, m.brand, m.model_name as model
            FROM reviews rv
            JOIN cars c ON rv.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            WHERE rv.user_id = ?
            ORDER BY rv.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Get an array of rental IDs that the user has reviewed
     */
    public function getReviewedRentalIds($userId) {
        $stmt = $this->db()->prepare("SELECT rental_id FROM reviews WHERE user_id = ?");
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();
        $ids = [];
        foreach ($rows as $row) {
            $ids[] = $row['rental_id'];
        }
        return $ids;
    }
}
?>
