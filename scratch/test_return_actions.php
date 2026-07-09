<?php
/**
 * Test script for Vehicle Return & Fine calculations
 */
require_once __DIR__ . '/../config/config.php';

// Setup autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Pass db connection
\App\Core\Model::setDB($pdo);

try {
    echo "Starting Phase 2 tests...\n";

    $driverModel = new \App\Models\Driver();
    $rentalModel = new \App\Models\Rental();
    $returnModel = new \App\Models\VehicleReturn();
    $carModel    = new \App\Models\Car();

    // 1. Setup mock driver
    echo "\n1. Creating test driver...\n";
    $driverId = $driverModel->create(
        "Sopir Return Test",
        "089988776655",
        "SIM-99887-6655",
        "Alamat Sopir",
        150000.00,
        "available"
    );
    echo "Driver created with ID: $driverId\n";

    // 2. Setup mock booking
    echo "\n2. Creating test rental (approved status)...\n";
    $userId = 1;
    $carId = 1;
    $startDate = date('Y-m-d', strtotime('-3 days'));
    $endDate = date('Y-m-d', strtotime('-1 days')); // ended yesterday
    $pricePerDay = 300000.00;
    
    // Create rental with driver
    $rentalModel->create(
        $userId,
        $carId,
        $startDate,
        $endDate,
        900000.00,
        1,
        $driverId,
        150000.00
    );

    // Get the rental ID
    $rentals = $rentalModel->getAllWithDetails();
    $rental = null;
    foreach ($rentals as $r) {
        if ($r['driver_id'] == $driverId) {
            $rental = $r;
            break;
        }
    }

    if (!$rental) {
        throw new Exception("FAILED: Rental not created successfully.");
    }

    // Set rental to approved (which marks driver as on_trip and car as rented)
    echo "Approving rental...\n";
    $rentalModel->updateStatusWithCarUpdate($rental['id'], 'approved', $carId);

    // Check statuses
    $car = $carModel->findById($carId);
    $driver = $driverModel->findById($driverId);
    echo "Car status (Expected: rented): {$car['status']}\n";
    echo "Driver status (Expected: on_trip): {$driver['status']}\n";

    if ($car['status'] !== 'rented' || $driver['status'] !== 'on_trip') {
        throw new Exception("FAILED: Initial states are incorrect.");
    }

    // 3. Process return (today, which is late by 1 day)
    echo "\n3. Processing return (1 day late, 80% fuel, damages)...\n";
    $actualReturnDate = date('Y-m-d');
    $endMileage = 120500;
    $fuelLevel = 80;
    $conditionDesc = "Pintu belakang baret kecil";
    $lateDays = 1;
    $lateFine = 300000.00;
    $fuelFine = 60000.00; // 20% missing * 3000 = Rp 60.000
    $damageFine = 100000.00; // Rp 100.000
    $totalFine = $lateFine + $fuelFine + $damageFine;
    $fineReason = "Terlambat 1 hari, BBM kurang 20%, baret pintu belakang";

    $returnId = $returnModel->create(
        $rental['id'],
        $actualReturnDate,
        $endMileage,
        $fuelLevel,
        $conditionDesc,
        $lateDays,
        $lateFine,
        $damageFine,
        $fuelFine,
        $totalFine,
        $fineReason
    );

    if ($returnId > 0) {
        echo "SUCCESS: Return record saved with ID: $returnId\n";
    } else {
        throw new Exception("FAILED: Failed to create return record.");
    }

    // 4. Verify post-return statuses
    echo "\n4. Verifying post-return statuses...\n";
    $rentalAfter = $rentalModel->findById($rental['id']);
    $carAfter = $carModel->findById($carId);
    $driverAfter = $driverModel->findById($driverId);

    echo "Rental status (Expected: completed): {$rentalAfter['status']}\n";
    echo "Car status (Expected: available): {$carAfter['status']}\n";
    echo "Driver status (Expected: available): {$driverAfter['status']}\n";

    if ($rentalAfter['status'] !== 'completed' || $carAfter['status'] !== 'available' || $driverAfter['status'] !== 'available') {
        throw new Exception("FAILED: Status updates on return failed.");
    }

    // 5. Verify return data retrieval
    echo "\n5. Verifying return details matching...\n";
    $retDetails = $returnModel->findByRentalId($rental['id']);
    if ($retDetails && 
        floatval($retDetails['total_fine']) === $totalFine && 
        intval($retDetails['end_mileage']) === $endMileage) {
        echo "SUCCESS: Return record details and fine amount match perfectly.\n";
    } else {
        throw new Exception("FAILED: Return details database mismatch.");
    }

    // 6. Verify customer side joins
    echo "\n6. Verifying getByUserId includes return details...\n";
    $customerRentals = $rentalModel->getByUserId($userId);
    $customerRentalMatch = null;
    foreach ($customerRentals as $cr) {
        if ($cr['id'] == $rental['id']) {
            $customerRentalMatch = $cr;
            break;
        }
    }

    if ($customerRentalMatch && 
        $customerRentalMatch['return_id'] == $returnId && 
        floatval($customerRentalMatch['total_fine']) === $totalFine) {
        echo "SUCCESS: Customer rentals listing successfully joined and returned return details.\n";
    } else {
        throw new Exception("FAILED: Customer listing return details join failed.");
    }

    // Cleanup
    echo "\n7. Cleaning up test records...\n";
    $pdo->exec("DELETE FROM returns WHERE id = $returnId");
    $pdo->exec("DELETE FROM rentals WHERE id = {$rental['id']}");
    $driverModel->delete($driverId);
    echo "Cleanup complete. All tests PASSED successfully!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    // Cleanup
    if (isset($returnId) && $returnId > 0) {
        $pdo->exec("DELETE FROM returns WHERE id = $returnId");
    }
    if (isset($rental['id'])) {
        $pdo->exec("DELETE FROM rentals WHERE id = {$rental['id']}");
    }
    if (isset($driverId)) {
        $driverModel->delete($driverId);
    }
}
?>
