<?php
namespace App\Controllers {
    // Inject mock move_uploaded_file in controller's namespace for CLI test
    function move_uploaded_file($filename, $destination) {
        echo "[Mock upload] Moving $filename to $destination\n";
        return copy($filename, $destination);
    }
}

namespace {
    // Start session if not active
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Set up mock customer session
    $_SESSION['user_id'] = 3; // Farid Customer
    $_SESSION['user_name'] = 'Farid Customer';
    $_SESSION['user_email'] = 'customer@gmail.com';
    $_SESSION['user_role'] = 'customer';

    // Load configuration and bootstrap autoloader
    require_once __DIR__ . '/../config/config.php';

    // Mock helper functions since we run in CLI
    if (!function_exists('setFlashMessage')) {
        function setFlashMessage($type, $message) {
            echo "[Flash Message - $type] $message\n";
        }
    }
    if (!function_exists('getFlashMessage')) {
        function getFlashMessage($type) {
            return null;
        }
    }
    if (!function_exists('isLoggedIn')) {
        function isLoggedIn() {
            return isset($_SESSION['user_id']);
        }
    }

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

    // Pass database connection
    \App\Core\Model::setDB($pdo);

    echo "Starting Profile & Document Upload Verification...\n";

    // Use a subclass or mock redirect to prevent CLI script from exiting/redirecting
    class TestAuthController extends \App\Controllers\AuthController {
        public $redirectedTo = null;
        
        public function redirect($url) {
            $this->redirectedTo = $url;
            echo "Redirected to: $url\n";
        }
    }

    $controller = new TestAuthController();

    // 1. Test Profile Update
    echo "\n--- 1. Testing Profile Update ---\n";
    $_POST['name'] = 'Farid Customer Verified';
    $_POST['phone'] = '087788990011';
    $_POST['address'] = 'Jalan Merdeka No. 45, Jakarta';

    $controller->updateProfile();

    // Check if database updated
    $userModel = new \App\Models\User();
    $user = $userModel->findById(3);
    if ($user['name'] === 'Farid Customer Verified' && 
        $user['phone'] === '087788990011' && 
        $user['address'] === 'Jalan Merdeka No. 45, Jakarta') {
        echo "SUCCESS: Profile information updated in database correctly.\n";
    } else {
        echo "FAILED: Profile information database mismatch.\n";
        print_r($user);
    }

    // 2. Test Document Upload
    echo "\n--- 2. Testing Document Upload ---\n";

    // Create dummy source files for mock upload
    $dummyKtpSource = __DIR__ . '/dummy_ktp.png';
    $dummySimSource = __DIR__ . '/dummy_sim.png';
    file_put_contents($dummyKtpSource, 'fake ktp image data');
    file_put_contents($dummySimSource, 'fake sim image data');

    // Mock $_FILES structure
    $_FILES['ktp_file'] = [
        'name' => 'my_ktp.png',
        'type' => 'image/png',
        'tmp_name' => $dummyKtpSource,
        'error' => UPLOAD_ERR_OK,
        'size' => filesize($dummyKtpSource)
    ];

    $_FILES['sim_file'] = [
        'name' => 'my_sim.png',
        'type' => 'image/png',
        'tmp_name' => $dummySimSource,
        'error' => UPLOAD_ERR_OK,
        'size' => filesize($dummySimSource)
    ];

    $controller->uploadDocuments();

    // Clean up local temp files
    if (file_exists($dummyKtpSource)) @unlink($dummyKtpSource);
    if (file_exists($dummySimSource)) @unlink($dummySimSource);

    // Verify uploaded paths in DB and disk
    $user = $userModel->findById(3);
    $uploadDir = __DIR__ . '/../assets/uploads/documents/';

    $ktpSuccess = false;
    $simSuccess = false;

    if (!empty($user['ktp_file']) && file_exists($uploadDir . $user['ktp_file'])) {
        echo "SUCCESS: KTP file uploaded and exists: " . $user['ktp_file'] . "\n";
        $ktpSuccess = true;
    } else {
        echo "FAILED: KTP file upload check failed.\n";
    }

    if (!empty($user['sim_file']) && file_exists($uploadDir . $user['sim_file'])) {
        echo "SUCCESS: SIM file uploaded and exists: " . $user['sim_file'] . "\n";
        $simSuccess = true;
    } else {
        echo "FAILED: SIM file upload check failed.\n";
    }

    if ($ktpSuccess && $simSuccess) {
        echo "\nALL TESTS PASSED SUCCESSFULLY!\n";
    } else {
        echo "\nSOME TESTS FAILED!\n";
    }
}
?>
