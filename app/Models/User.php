<?php
namespace App\Models;

use App\Core\Model;

class User extends Model {
    /**
     * Find a user by their email
     * @param string $email
     * @return array|false
     */
    public function findByEmail($email) {
        $stmt = $this->db()->prepare("
            SELECT id, name, email, password, role, phone, address, ktp_file, sim_file, profile_photo 
            FROM users 
            WHERE email = ? AND deleted_at IS NULL
        ");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Create a new user account
     * @param string $name
     * @param string $email
     * @param string $password hashed password
     * @param string $role user role (customer, staff, admin)
     * @return bool
     */
    public function create($name, $email, $password, $role = 'customer') {
        $createdBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            INSERT INTO users (name, email, password, role, created_by) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$name, $email, $password, $role, $createdBy]);
    }

    /**
     * Find user by ID
     * @param int $id
     * @return array|false
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("
            SELECT id, name, email, role, phone, address, ktp_file, sim_file, profile_photo, created_at 
            FROM users 
            WHERE id = ? AND deleted_at IS NULL
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get all users with optional search and role filtering
     * @param string $search
     * @param string $role
     * @return array
     */
    public function getAll($search = '', $role = '') {
        $sql = "SELECT id, name, email, role, created_at FROM users WHERE deleted_at IS NULL";
        $params = [];

        if ($search) {
            $sql .= " AND (name LIKE ? OR email LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }

        $sql .= " ORDER BY created_at ASC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Update an existing user
     * @param int $id
     * @param string $name
     * @param string $email
     * @param string|null $hashedPassword hashed password (null if not changing)
     * @param string $role
     * @return bool
     */
    public function update($id, $name, $email, $hashedPassword, $role) {
        $updatedBy = \getCurrentUserId();
        if ($hashedPassword !== null && $hashedPassword !== '') {
            $stmt = $this->db()->prepare("
                UPDATE users 
                SET name = ?, email = ?, password = ?, role = ?, updated_by = ? 
                WHERE id = ? AND deleted_at IS NULL
            ");
            return $stmt->execute([$name, $email, $hashedPassword, $role, $updatedBy, $id]);
        } else {
            $stmt = $this->db()->prepare("
                UPDATE users 
                SET name = ?, email = ?, role = ?, updated_by = ? 
                WHERE id = ? AND deleted_at IS NULL
            ");
            return $stmt->execute([$name, $email, $role, $updatedBy, $id]);
        }
    }

    /**
     * Delete a user (soft delete)
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $deletedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("UPDATE users SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ? WHERE id = ?");
        return $stmt->execute([$deletedBy, $id]);
    }

    /**
     * Count all users
     * @return int
     */
    public function countAll() {
        $stmt = $this->db()->query("SELECT COUNT(*) FROM users WHERE deleted_at IS NULL");
        return intval($stmt->fetchColumn());
    }

    /**
     * Count users by their role
     * @param string $role
     * @return int
     */
    public function countByRole($role) {
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM users WHERE role = ? AND deleted_at IS NULL");
        $stmt->execute([$role]);
        return intval($stmt->fetchColumn());
    }

    /**
     * Update user profile information (Self service)
     * @param int $id
     * @param string $name
     * @param string $phone
     * @param string $address
     * @return bool
     */
    public function updateProfile($id, $name, $phone, $address) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            UPDATE users 
            SET name = ?, phone = ?, address = ?, updated_by = ? 
            WHERE id = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$name, $phone, $address, $updatedBy, $id]);
    }

    /**
     * Update verification document paths
     * @param int $id
     * @param string|null $ktpPath
     * @param string|null $simPath
     * @return bool
     */
    public function updateDocuments($id, $ktpPath = null, $simPath = null) {
        $updatedBy = \getCurrentUserId();
        $sql = "UPDATE users SET ";
        $params = [];
        if ($ktpPath !== null) {
            $sql .= "ktp_file = ?";
            $params[] = $ktpPath;
        }
        if ($simPath !== null) {
            if ($ktpPath !== null) {
                $sql .= ", ";
            }
            $sql .= "sim_file = ?";
            $params[] = $simPath;
        }
        $sql .= ", updated_by = ? WHERE id = ? AND deleted_at IS NULL";
        $params[] = $updatedBy;
        $params[] = $id;
        
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute($params);
    }
    
    /**
     * Update user's password by ID
     */
    public function updatePassword($id, $hashedPassword) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            UPDATE users 
            SET password = ?, updated_by = ? 
            WHERE id = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$hashedPassword, $updatedBy, $id]);
    }
    
    /**
     * Update user's profile photo
     */
    public function updateProfilePhoto($id, $fileName) {
        $updatedBy = \getCurrentUserId();
        $stmt = $this->db()->prepare("
            UPDATE users 
            SET profile_photo = ?, updated_by = ? 
            WHERE id = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$fileName, $updatedBy, $id]);
    }
}
?>
