<?php
namespace App\Models;

use App\Core\Model;

class PasswordReset extends Model {

    /**
     * Create or replace a reset token for an email
     */
    public function upsert($email, $token, $expiresAt) {
        // Remove old tokens first
        $this->db()->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);
        // Insert new token
        $stmt = $this->db()->prepare(
            "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$email, $token, $expiresAt]);
    }

    /**
     * Find a valid (non-expired) reset record by token
     */
    public function findValidToken($token) {
        $stmt = $this->db()->prepare(
            "SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()"
        );
        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    /**
     * Delete a token (invalidate after use)
     */
    public function deleteToken($token) {
        $stmt = $this->db()->prepare("DELETE FROM password_resets WHERE token = ?");
        return $stmt->execute([$token]);
    }

    /**
     * Clean up expired tokens
     */
    public function purgeExpired() {
        $this->db()->query("DELETE FROM password_resets WHERE expires_at < NOW()");
    }
}
?>
