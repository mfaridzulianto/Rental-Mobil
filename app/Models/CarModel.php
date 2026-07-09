<?php
namespace App\Models;

use App\Core\Model;

class CarModel extends Model {
    /**
     * Get all car models
     * @return array
     */
    public function getAll() {
        $stmt = $this->db()->query("SELECT * FROM car_models ORDER BY brand, model_name");
        return $stmt->fetchAll();
    }

    /**
     * Find a car model by its ID
     * @param int $id
     * @return array|false
     */
    public function findById($id) {
        $stmt = $this->db()->prepare("SELECT * FROM car_models WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Insert a new car model
     * @param string $brand
     * @param string $modelName
     * @param float $pricePerDay
     * @param string $transmission (manual, automatic)
     * @param int $seats
     * @param string $fuelType
     * @param string|null $image
     * @return int last inserted model ID
     */
    public function create($brand, $modelName, $pricePerDay, $transmission = 'manual', $seats = 5, $fuelType = 'Bensin', $image = null) {
        $stmt = $this->db()->prepare("
            INSERT INTO car_models (brand, model_name, price_per_day, transmission, seats, fuel_type, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$brand, $modelName, $pricePerDay, $transmission, $seats, $fuelType, $image]);
        return intval($this->db()->lastInsertId());
    }

    /**
     * Update an existing car model
     * @param int $id
     * @param string $brand
     * @param string $modelName
     * @param float $pricePerDay
     * @param string $transmission
     * @param int $seats
     * @param string $fuelType
     * @param string|null $image
     * @return bool
     */
    public function update($id, $brand, $modelName, $pricePerDay, $transmission, $seats, $fuelType, $image) {
        $stmt = $this->db()->prepare("
            UPDATE car_models 
            SET brand = ?, model_name = ?, price_per_day = ?, transmission = ?, seats = ?, fuel_type = ?, image = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$brand, $modelName, $pricePerDay, $transmission, $seats, $fuelType, $image, $id]);
    }

    /**
     * Delete a car model
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $stmt = $this->db()->prepare("DELETE FROM car_models WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
