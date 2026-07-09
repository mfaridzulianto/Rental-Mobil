<?php
/**
 * Test script for Driver & Booking integration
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
    echo "Starting tests...\n";

    $driverModel = new \App\Models\Driver();
    $rentalModel = new \App\Models\Rental();

    // 1. Create a test driver
    echo "\n1. Creating test driver...\n";
    $driverName = "Sopir Test " . time();
    $driverId = $driverModel->create(
        $driverName,
        "081234567890",
        "SIM-12345-6789",
        "Jalan Test No. 123",
        150000.00,
        "available",
        null
    );
    echo "Driver created with ID: $driverId\n";

    // Verify driver exists
    $driver = $driverModel->findById($driverId);
    if ($driver && $driver['name'] === $driverName) {
        echo "SUCCESS: Driver found in database.\n";
    } else {
        throw new Exception("FAILED: Driver not found or name mismatch.");
    }

    // 2. Test Availability before booking
    echo "\n2. Testing availability before booking...\n";
    $startDate = date('Y-m-d', strtotime('+5 days'));
    $endDate = date('Y-m-d', strtotime('+7 days'));
    $availableDrivers = $driverModel->getAvailableDriversForDates($startDate, $endDate);
    $availableIds = array_column($availableDrivers, 'id');
    
    if (in_array($driverId, $availableIds)) {
        echo "SUCCESS: New driver is available for booking dates: $startDate to $endDate.\n";
    } else {
        throw new Exception("FAILED: Driver should be available but is not.");
    }

    // 3. Create a mock booking with driver
    echo "\n3. Creating booking with driver...\n";
    $userId = 1; // Admin user
    $carId = 1;  // First car
    $days = 3;   // 5 to 7 is 3 days
    $carPricePerDay = 300000.00; // Mock or actual price check doesn't matter for custom create
    $driverPrice = 150000.00;
    $totalPrice = ($carPricePerDay + $driverPrice) * $days;

    $success = $rentalModel->create(
        $userId,
        $carId,
        $startDate,
        $endDate,
        $totalPrice,
        1, // withDriver = 1
        $driverId,
        $driverPrice
    );

    if ($success) {
        echo "SUCCESS: Booking with driver created in database.\n";
    } else {
        throw new Exception("FAILED: Failed to create booking.");
    }

    // Get the rental we just created to get its ID
    $rentals = $rentalModel->getAllWithDetails();
    $rental = null;
    foreach ($rentals as $r) {
        if ($r['driver_id'] == $driverId) {
            $rental = $r;
            break;
        }
    }

    if ($rental) {
        echo "Found rental ID: {$rental['id']} with total price Rp " . number_format($rental['total_price'], 0, ',', '.') . "\n";
        echo "Driver Name in Rental query: {$rental['driver_name']}\n";
    } else {
        throw new Exception("FAILED: Rental not found in database.");
    }

    // 4. Test Availability after booking (should be NOT available)
    echo "\n4. Testing availability after booking...\n";
    $availableDriversAfter = $driverModel->getAvailableDriversForDates($startDate, $endDate);
    $availableIdsAfter = array_column($availableDriversAfter, 'id');
    
    if (!in_array($driverId, $availableIdsAfter)) {
        echo "SUCCESS: Driver is now correctly filtered out (NOT available) during booking dates.\n";
    } else {
        throw new Exception("FAILED: Driver is still listed as available despite the active booking.");
    }

    // 5. Test status transitions updates driver status
    echo "\n5. Testing driver status change on rental status updates...\n";
    
    // Check initial driver status (available)
    $driver = $driverModel->findById($driverId);
    echo "Initial driver status: {$driver['status']}\n";

    // Approve the rental -> should change driver to 'on_trip'
    echo "Approving rental...\n";
    $rentalModel->updateStatusWithCarUpdate($rental['id'], 'approved', $carId);
    $driver = $driverModel->findById($driverId);
    echo "Driver status after approval: {$driver['status']} (Expected: on_trip)\n";
    if ($driver['status'] !== 'on_trip') {
        throw new Exception("FAILED: Driver status did not change to on_trip.");
    }

    // Complete the rental -> should change driver back to 'available'
    echo "Completing rental...\n";
    $rentalModel->updateStatusWithCarUpdate($rental['id'], 'completed', $carId);
    $driver = $driverModel->findById($driverId);
    echo "Driver status after completion: {$driver['status']} (Expected: available)\n";
    if ($driver['status'] !== 'available') {
        throw new Exception("FAILED: Driver status did not revert to available.");
    }

    // Cleanup: Delete test rental and driver
    echo "\n6. Cleaning up test records...\n";
    $pdo->exec("DELETE FROM rentals WHERE driver_id = $driverId");
    $driverModel->delete($driverId);
    echo "Cleanup complete. All tests PASSED successfully!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    // Cleanup anyway
    if (isset($driverId)) {
        $pdo->exec("DELETE FROM rentals WHERE driver_id = $driverId");
        $driverModel->delete($driverId);
    }
}
?>
