<?php
namespace App\Models;

use App\Core\Model;

class BankAccount extends Model {

    /**
     * Get all bank accounts ordered by sort_order
     */
    public function getAll() {
        $stmt = $this->db()->query("SELECT * FROM bank_accounts ORDER BY sort_order ASC, id ASC");
        return $stmt->fetchAll();
    }

    /**
     * Get only active bank accounts (for customer display)
     */
    public function getActive() {
        $stmt = $this->db()->query("SELECT * FROM bank_accounts WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
        return $stmt->fetchAll();
    }

    /**
     * Find by ID
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("SELECT * FROM bank_accounts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Create a new bank account entry
     */
    public function create($bankName, $accountNumber, $accountHolder, $isActive = 1) {
        $stmt = $this->db()->prepare("
            INSERT INTO bank_accounts (bank_name, account_number, account_holder, is_active)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$bankName, $accountNumber, $accountHolder, intval($isActive)]);
    }

    /**
     * Update a bank account entry
     */
    public function update($id, $bankName, $accountNumber, $accountHolder, $isActive) {
        $stmt = $this->db()->prepare("
            UPDATE bank_accounts
            SET bank_name = ?, account_number = ?, account_holder = ?, is_active = ?
            WHERE id = ?
        ");
        return $stmt->execute([$bankName, $accountNumber, $accountHolder, intval($isActive), $id]);
    }

    /**
     * Delete a bank account entry
     */
    public function delete($id) {
        $stmt = $this->db()->prepare("DELETE FROM bank_accounts WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Toggle active status
     */
    public function toggleActive($id, $isActive) {
        $stmt = $this->db()->prepare("UPDATE bank_accounts SET is_active = ? WHERE id = ?");
        return $stmt->execute([intval($isActive), $id]);
    }

    /**
     * Count all bank accounts
     */
    public function countAll() {
        $stmt = $this->db()->query("SELECT COUNT(*) FROM bank_accounts");
        return intval($stmt->fetchColumn());
    }
}
?>
