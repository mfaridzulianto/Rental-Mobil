<?php
/**
 * Test script for Promo & Maintenance systems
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
    echo "Starting Phase 3 tests...\n";

    $promoModel = new \App\Models\Promo();
    $maintenanceModel = new \App\Models\Maintenance();

    // 1. Create a promo code
    echo "\n1. Creating test promo code...\n";
    $promoCode = "TESTPROMO" . time();
    $success = $promoModel->create(
        $promoCode,
        'percentage',
        10.00,
        200000.00, // min transaction
        50000.00,  // max discount (cap)
        date('Y-m-d', strtotime('-1 day')), // start date
        date('Y-m-d', strtotime('+5 days'))  // end date
    );

    if ($success) {
        echo "SUCCESS: Promo code $promoCode created.\n";
    } else {
        throw new Exception("FAILED: to create promo code.");
    }

    // 2. Validate promo with 300,000 subtotal
    echo "\n2. Validating promo code with subtotal Rp 300.000...\n";
    $result1 = $promoModel->validateCode($promoCode, 300000.00);
    echo "Result: " . ($result1['valid'] ? 'VALID' : 'INVALID') . " - Message: {$result1['message']}\n";
    if ($result1['valid'] && floatval($result1['discount_amount']) === 30000.00) {
        echo "SUCCESS: Discount amount (Rp " . number_format($result1['discount_amount'], 0, ',', '.') . ") matches expected 10% (Rp 30.000).\n";
    } else {
        throw new Exception("FAILED: Discount calculation error for subtotal Rp 300.000.");
    }

    // 3. Validate promo with 600,000 subtotal (expected to trigger cap of 50,000)
    echo "\n3. Validating promo code with subtotal Rp 600.000 (triggering cap)...\n";
    $result2 = $promoModel->validateCode($promoCode, 600000.00);
    echo "Result: " . ($result2['valid'] ? 'VALID' : 'INVALID') . " - Message: {$result2['message']}\n";
    if ($result2['valid'] && floatval($result2['discount_amount']) === 50000.00) {
        echo "SUCCESS: Discount capped correctly at Rp " . number_format($result2['discount_amount'], 0, ',', '.') . ".\n";
    } else {
        throw new Exception("FAILED: Discount cap logic failed.");
    }

    // 4. Validate promo with 150,000 subtotal (expected to fail min transaction)
    echo "\n4. Validating promo code with subtotal Rp 150.000 (below min transaction)...\n";
    $result3 = $promoModel->validateCode($promoCode, 150000.00);
    echo "Result: " . ($result3['valid'] ? 'VALID' : 'INVALID') . " - Message: {$result3['message']}\n";
    if (!$result3['valid']) {
        echo "SUCCESS: Correctly rejected due to minimum transaction requirement.\n";
    } else {
        throw new Exception("FAILED: Promo accepted despite subtotal being lower than minimum.");
    }

    // 5. Create maintenance log
    echo "\n5. Creating vehicle maintenance log...\n";
    $carId = 1;
    $maintDate = date('Y-m-d');
    $maintType = "Ganti Oli";
    $maintDesc = "Ganti Oli Shell Helix HX8 5W-30 di Shell Kelapa Gading";
    $maintCost = 450000.00;

    $maintSuccess = $maintenanceModel->create(
        $carId,
        $maintDate,
        $maintType,
        $maintDesc,
        $maintCost
    );

    if ($maintSuccess) {
        echo "SUCCESS: Vehicle maintenance log created.\n";
    } else {
        throw new Exception("FAILED: Failed to create maintenance log.");
    }

    // 6. Verify maintenance retrieval
    echo "\n6. Verifying maintenance log retrieval...\n";
    $logs = $maintenanceModel->getAll();
    $foundLog = null;
    foreach ($logs as $log) {
        if ($log['car_id'] == $carId && $log['type'] === $maintType) {
            $foundLog = $log;
            break;
        }
    }

    if ($foundLog && floatval($foundLog['cost']) === $maintCost) {
        echo "SUCCESS: Log retrieved successfully. Joined Plate Number: {$foundLog['plate_number']} (Car: {$foundLog['brand']} {$foundLog['model']})\n";
    } else {
        throw new Exception("FAILED: Maintenance log retrieval or car join failed.");
    }

    // Cleanup
    echo "\n7. Cleaning up test records...\n";
    $promo = $promoModel->findByCode($promoCode);
    if ($promo) {
        $promoModel->delete($promo['id']);
    }
    if ($foundLog) {
        $maintenanceModel->delete($foundLog['id']);
    }
    echo "Cleanup complete. All Phase 3 tests PASSED successfully!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    // Cleanup anyway
    if (isset($promoCode)) {
        $promo = $promoModel->findByCode($promoCode);
        if ($promo) $promoModel->delete($promo['id']);
    }
    if (isset($foundLog)) {
        $maintenanceModel->delete($foundLog['id']);
    }
}
?>
