<?php
namespace App\Models;

use App\Core\Model;

class Promo extends Model {
    /**
     * Get all promos
     */
    public function getAll($search = '') {
        $sql = "SELECT * FROM promos WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND code LIKE ?";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find a promo by ID
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("SELECT * FROM promos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Find a promo by code
     */
    public function findByCode($code) {
        $stmt = $this->db()->prepare("SELECT * FROM promos WHERE code = ?");
        $stmt->execute([$code]);
        return $stmt->fetch();
    }

    /**
     * Insert a new promo code
     */
    public function create($code, $discountType, $discountValue, $minTransaction, $maxDiscount, $startDate, $endDate, $isActive = 1) {
        $stmt = $this->db()->prepare("
            INSERT INTO promos (code, discount_type, discount_value, min_transaction, max_discount, start_date, end_date, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$code, $discountType, $discountValue, $minTransaction, $maxDiscount, $startDate, $endDate, $isActive]);
    }

    /**
     * Update an existing promo code
     */
    public function update($id, $code, $discountType, $discountValue, $minTransaction, $maxDiscount, $startDate, $endDate, $isActive) {
        $stmt = $this->db()->prepare("
            UPDATE promos 
            SET code = ?, discount_type = ?, discount_value = ?, min_transaction = ?, max_discount = ?, start_date = ?, end_date = ?, is_active = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$code, $discountType, $discountValue, $minTransaction, $maxDiscount, $startDate, $endDate, $isActive, $id]);
    }

    /**
     * Delete a promo code
     */
    public function delete($id) {
        $stmt = $this->db()->prepare("DELETE FROM promos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Validate code and return discount amount if valid
     */
    public function validateCode($code, $transactionAmount) {
        $stmt = $this->db()->prepare("SELECT * FROM promos WHERE code = ? AND is_active = 1");
        $stmt->execute([$code]);
        $promo = $stmt->fetch();

        if (!$promo) {
            return ['valid' => false, 'message' => 'Kode promo tidak valid atau tidak aktif.'];
        }

        $today = date('Y-m-d');
        if ($today < $promo['start_date'] || $today > $promo['end_date']) {
            return ['valid' => false, 'message' => 'Kode promo sudah kedaluwarsa atau belum berlaku.'];
        }

        if ($transactionAmount < floatval($promo['min_transaction'])) {
            return ['valid' => false, 'message' => 'Minimum transaksi untuk menggunakan promo ini adalah Rp ' . number_format($promo['min_transaction'], 0, ',', '.') . '.'];
        }

        // Calculate discount
        $discount = 0.00;
        if ($promo['discount_type'] === 'fixed') {
            $discount = floatval($promo['discount_value']);
        } else { // percentage
            $discount = $transactionAmount * (floatval($promo['discount_value']) / 100);
            // Apply cap
            $maxDiscount = floatval($promo['max_discount']);
            if ($maxDiscount > 0 && $discount > $maxDiscount) {
                $discount = $maxDiscount;
            }
        }

        // Ensure discount doesn't exceed total transaction
        if ($discount > $transactionAmount) {
            $discount = $transactionAmount;
        }

        return [
            'valid' => true,
            'promo' => $promo,
            'discount_amount' => $discount,
            'message' => 'Promo berhasil digunakan!'
        ];
    }
}
?>
