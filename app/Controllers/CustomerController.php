<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\BankAccount;
use App\Models\Review;

class CustomerController extends Controller {
    private $carModel;
    private $rentalModel;

    public function __construct() {
        // Protect all customer routes
        requireRole('customer');
        $this->carModel = new Car();
        $this->rentalModel = new Rental();
    }

    /**
     * Browse available cars
     */
    public function cars() {
        $search       = $_GET['search'] ?? '';
        $minPrice     = $_GET['min_price'] ?? '';
        $maxPrice     = $_GET['max_price'] ?? '';
        $transmission = $_GET['transmission'] ?? '';
        $seats        = $_GET['seats'] ?? '';
        $fuelType     = $_GET['fuel_type'] ?? '';

        $cars      = $this->carModel->getAvailableCars($search, $minPrice, $maxPrice, $transmission, $seats, $fuelType);
        $fuelTypes = $this->carModel->getDistinctFuelTypes();
        $seatOptions = $this->carModel->getDistinctSeats();

        $this->view('customer/cars', [
            'pageTitle'    => 'Browse Cars',
            'cars'         => $cars,
            'search'       => $search,
            'minPrice'     => $minPrice,
            'maxPrice'     => $maxPrice,
            'transmission' => $transmission,
            'seats'        => $seats,
            'fuelType'     => $fuelType,
            'fuelTypes'    => $fuelTypes,
            'seatOptions'  => $seatOptions,
        ]);
    }

    /**
     * Show detailed information about a specific car
     * @param array $params Route params containing 'id'
     */
    public function carDetail($params = []) {
        $carId = intval($params['id'] ?? 0);

        if (!$carId) {
            setFlashMessage('error', 'Mobil tidak ditemukan.');
            $this->redirect('/customer/cars');
        }

        $car = $this->carModel->findById($carId);

        if (!$car || $car['status'] !== 'available') {
            setFlashMessage('error', 'Mobil tidak tersedia atau sudah tidak ada.');
            $this->redirect('/customer/cars');
        }

        // Get booked date ranges for availability calendar
        $bookedDates = $this->rentalModel->getBookedDateRanges($carId);

        // Get reviews & rating stats
        $reviewModel = new Review();
        $reviews     = $reviewModel->getByCarId($carId);
        $carStats    = $reviewModel->getCarStats($carId);

        $this->view('customer/car_detail', [
            'pageTitle'   => $car['brand'] . ' ' . $car['model'],
            'car'         => $car,
            'bookedDates' => $bookedDates,
            'reviews'     => $reviews,
            'carStats'    => $carStats,
        ]);
    }

    /**
     * Show rentals history and optionally rent form
     */
    public function rentals() {
        $userId = getCurrentUserId();
        $action = $_GET['action'] ?? '';
        $carId = intval($_GET['car_id'] ?? 0);
        $selectedCar = null;

        // If trying to book a new car, check its availability
        if ($action === 'new' && $carId > 0) {
            $selectedCar = $this->carModel->findById($carId);
            
            if (!$selectedCar || $selectedCar['status'] !== 'available') {
                setFlashMessage('error', 'Car is not available for rental.');
                $this->redirect('/customer/cars');
            }
        }

        $rentals      = $this->rentalModel->getByUserId($userId);
        $bankModel    = new BankAccount();
        $bankAccounts = $bankModel->getActive();
        
        // Fetch IDs of rentals that the user has already reviewed
        $reviewModel = new \App\Models\Review();
        $reviewedRentalIds = $reviewModel->getReviewedRentalIds($userId);

        $this->view('customer/rentals', [
            'pageTitle'         => 'My Rentals',
            'rentals'           => $rentals,
            'selectedCar'       => $selectedCar,
            'bankAccounts'      => $bankAccounts,
            'reviewedRentalIds' => $reviewedRentalIds,
            'error'             => getFlashMessage('error_form') // Capture form-specific errors
        ]);
    }

    /**
     * Handle rental submission
     */
    public function createRental() {
        $userId = getCurrentUserId();
        $carId = intval($_POST['car_id'] ?? 0);
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $withDriver = isset($_POST['with_driver']) && $_POST['with_driver'] === '1' ? 1 : 0;
        $driverId = $withDriver ? intval($_POST['driver_id'] ?? 0) : null;

        // Validate fields
        if (!$carId || !$startDate || !$endDate) {
            setFlashMessage('error_form', 'Please fill in all fields.');
            $this->redirect("/customer/rentals?action=new&car_id=$carId");
        }

        if ($startDate > $endDate) {
            setFlashMessage('error_form', 'End date must be after start date.');
            $this->redirect("/customer/rentals?action=new&car_id=$carId");
        }

        if ($startDate < date('Y-m-d')) {
            setFlashMessage('error_form', 'Start date cannot be in the past.');
            $this->redirect("/customer/rentals?action=new&car_id=$carId");
        }

        // Check car exists and is available
        $car = $this->carModel->findById($carId);
        if (!$car || $car['status'] !== 'available') {
            setFlashMessage('error', 'Car is no longer available.');
            $this->redirect('/customer/cars');
        }

        // Check overlapping bookings for car
        $overlapCount = $this->rentalModel->checkOverlappingRentals($carId, $startDate, $endDate);
        if ($overlapCount > 0) {
            setFlashMessage('error_form', 'This car is already booked for the selected dates.');
            $this->redirect("/customer/rentals?action=new&car_id=$carId");
        }

        // Validate driver and availability if driver is selected
        $driverPrice = 0.00;
        if ($withDriver) {
            if (!$driverId) {
                setFlashMessage('error_form', 'Silakan pilih sopir.');
                $this->redirect("/customer/rentals?action=new&car_id=$carId");
            }

            $driverModel = new \App\Models\Driver();
            $driver = $driverModel->findById($driverId);

            if (!$driver) {
                setFlashMessage('error_form', 'Sopir tidak ditemukan.');
                $this->redirect("/customer/rentals?action=new&car_id=$carId");
            }

            // Verify driver availability
            $availableDrivers = $driverModel->getAvailableDriversForDates($startDate, $endDate);
            $availableDriverIds = array_column($availableDrivers, 'id');
            if (!in_array($driverId, $availableDriverIds)) {
                setFlashMessage('error_form', 'Sopir yang dipilih tidak tersedia pada tanggal tersebut.');
                $this->redirect("/customer/rentals?action=new&car_id=$carId");
            }

            $driverPrice = floatval($driver['daily_rate']);
        }

        // Calculate price
        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        $days = $start->diff($end)->days + 1;
        
        $subtotal = ($car['price_per_day'] + $driverPrice) * $days;
        $promoCode = trim(strtoupper($_POST['promo_code'] ?? ''));
        $discountAmount = 0.00;

        if (!empty($promoCode)) {
            $promoModel = new \App\Models\Promo();
            $result = $promoModel->validateCode($promoCode, $subtotal);
            if ($result['valid']) {
                $discountAmount = floatval($result['discount_amount']);
            } else {
                setFlashMessage('error_form', 'Kode promo tidak valid: ' . $result['message']);
                $this->redirect("/customer/rentals?action=new&car_id=$carId");
            }
        }

        $totalPrice = $subtotal - $discountAmount;

        // Save rental
        if ($this->rentalModel->create($userId, $carId, $startDate, $endDate, $totalPrice, $withDriver, $driverId, $driverPrice, $promoCode, $discountAmount)) {
            setFlashMessage('success', 'Rental request submitted successfully! Waiting for approval.');
            $this->redirect('/customer/rentals');
        } else {
            setFlashMessage('error_form', 'Failed to create rental. Please try again.');
            $this->redirect("/customer/rentals?action=new&car_id=$carId");
        }
    }

    /**
     * Handle rental cancellation
     */
    public function cancelRental() {
        $userId = getCurrentUserId();
        $rentalId = intval($_POST['rental_id'] ?? 0);

        // Verify rental belongs to user and is pending
        $rental = $this->rentalModel->findByIdAndUser($rentalId, $userId);
        
        if ($rental && $rental['status'] === 'pending') {
            if ($this->rentalModel->cancel($rentalId)) {
                setFlashMessage('success', 'Rental cancelled successfully.');
            } else {
                setFlashMessage('error', 'Failed to cancel rental.');
            }
        } else {
            setFlashMessage('error', 'Cannot cancel this rental.');
        }

        $this->redirect('/customer/rentals');
    }

    /**
     * Handle payment proof upload submission
     */
    public function uploadPayment() {
        $userId = getCurrentUserId();
        $rentalId = intval($_POST['rental_id'] ?? 0);

        // Verify rental belongs to user and is unpaid
        $rental = $this->rentalModel->findByIdAndUser($rentalId, $userId);
        
        if (!$rental) {
            setFlashMessage('error', 'Rental not found.');
            $this->redirect('/customer/rentals');
        }

        if ($rental['payment_status'] !== 'unpaid') {
            setFlashMessage('error', 'Payment has already been uploaded or processed.');
            $this->redirect('/customer/rentals');
        }

        if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['payment_proof']['type'];

            if (in_array($fileType, $allowedTypes)) {
                $extension = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
                $imageName = 'pay_' . $rentalId . '_' . uniqid() . '.' . $extension;
                $uploadDir = 'assets/images/payments/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $uploadDir . $imageName)) {
                    if ($this->rentalModel->uploadPaymentProof($rentalId, $imageName)) {
                        setFlashMessage('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi.');
                    } else {
                        // Cleanup uploaded file on DB fail
                        unlink($uploadDir . $imageName);
                        setFlashMessage('error', 'Gagal memperbarui status pembayaran.');
                    }
                } else {
                    setFlashMessage('error', 'Gagal memindahkan file yang diunggah.');
                }
            } else {
                setFlashMessage('error', 'Format gambar salah. Harap unggah JPG, PNG, GIF, atau WebP.');
            }
        } else {
            setFlashMessage('error', 'Harap pilih file bukti pembayaran.');
        }

        $this->redirect('/customer/rentals');
    }

    /**
     * Handle review submission for a completed rental
     */
    public function submitReview() {
        $userId   = getCurrentUserId();
        $rentalId = intval($_POST['rental_id'] ?? 0);
        $carId    = intval($_POST['car_id'] ?? 0);
        $rating   = intval($_POST['rating'] ?? 0);
        $comment  = trim($_POST['comment'] ?? '');

        // Validate rating
        if ($rating < 1 || $rating > 5) {
            setFlashMessage('error', 'Rating harus antara 1 sampai 5 bintang.');
            $this->redirect('/customer/rentals');
        }

        // Verify rental belongs to user and is completed
        $rental = $this->rentalModel->findByIdAndUser($rentalId, $userId);
        if (!$rental || $rental['status'] !== 'completed') {
            setFlashMessage('error', 'Ulasan hanya bisa diberikan untuk rental yang sudah selesai.');
            $this->redirect('/customer/rentals');
        }

        // Check if review already exists
        $reviewModel = new Review();
        if ($reviewModel->findByRentalId($rentalId)) {
            setFlashMessage('error', 'Kamu sudah memberikan ulasan untuk rental ini.');
            $this->redirect('/customer/rentals');
        }

        if ($reviewModel->create($rentalId, $userId, $carId, $rating, $comment)) {
            setFlashMessage('success', 'Terima kasih! Ulasan kamu berhasil dikirim. ⭐');
        } else {
            setFlashMessage('error', 'Gagal mengirim ulasan. Silakan coba lagi.');
        }

        $this->redirect('/customer/rentals');
    }

    /**
     * AJAX endpoint to get available drivers for selected date range
     */
    public function getAvailableDrivers() {
        header('Content-Type: application/json');
        
        $startDate = $_GET['start_date'] ?? '';
        $endDate = $_GET['end_date'] ?? '';
        
        if (empty($startDate) || empty($endDate)) {
            echo json_encode([]);
            exit();
        }
        
        $driverModel = new \App\Models\Driver();
        $drivers = $driverModel->getAvailableDriversForDates($startDate, $endDate);
        
        // Format daily rate for JS display
        foreach ($drivers as &$driver) {
            $driver['daily_rate_formatted'] = 'Rp ' . number_format($driver['daily_rate'], 0, ',', '.');
        }
        
        echo json_encode($drivers);
        exit();
    }

    /**
     * AJAX endpoint to validate promo code and return discount details
     */
    public function checkPromo() {
        header('Content-Type: application/json');
        
        $code = trim(strtoupper($_POST['code'] ?? ''));
        $subtotal = floatval($_POST['subtotal'] ?? 0);
        
        if (empty($code)) {
            echo json_encode(['valid' => false, 'message' => 'Harap masukkan kode promo.']);
            exit();
        }
        
        $promoModel = new \App\Models\Promo();
        $result = $promoModel->validateCode($code, $subtotal);
        
        if ($result['valid']) {
            $discountAmount = $result['discount_amount'];
            $newTotal = $subtotal - $discountAmount;
            
            echo json_encode([
                'valid' => true,
                'discount_amount' => $discountAmount,
                'discount_amount_formatted' => 'Rp ' . number_format($discountAmount, 0, ',', '.'),
                'new_total' => $newTotal,
                'new_total_formatted' => 'Rp ' . number_format($newTotal, 0, ',', '.'),
                'message' => $result['message']
            ]);
        } else {
            echo json_encode([
                'valid' => false,
                'message' => $result['message']
            ]);
        }
        exit();
    }

    /**
     * Show printable invoice for a specific rental
     * @param array $params Route params containing 'id'
     */
    public function invoice($params = []) {
        $rentalId = intval($params['id'] ?? 0);
        $userId = \getCurrentUserId();

        if (!$rentalId) {
            setFlashMessage('error', 'Invoice tidak ditemukan.');
            $this->redirect('/customer/rentals');
        }

        // Fetch full rental details for invoice
        $db = \App\Core\Model::getDB();
        $stmt = $db->prepare("
            SELECT r.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone, u.address as customer_address,
                   m.brand, m.model_name as model, c.plate_number, m.price_per_day,
                   d.name as driver_name, d.daily_rate as driver_rate
            FROM rentals r
            JOIN users u ON r.user_id = u.id
            JOIN cars c ON r.car_id = c.id
            JOIN car_models m ON c.model_id = m.id
            LEFT JOIN drivers d ON r.driver_id = d.id
            WHERE r.id = ? AND r.deleted_at IS NULL
        ");
        $stmt->execute([$rentalId]);
        $rental = $stmt->fetch();

        // Ensure rental exists and belongs to the current user
        if (!$rental || $rental['user_id'] != $userId) {
            setFlashMessage('error', 'Invoice tidak ditemukan atau Anda tidak memiliki akses.');
            $this->redirect('/customer/rentals');
        }

        // We can only print invoice if payment is verified/paid
        if ($rental['payment_status'] !== 'paid') {
            setFlashMessage('warning', 'Invoice hanya tersedia untuk penyewaan yang sudah Lunas.');
            $this->redirect('/customer/rentals');
        }

        $this->view('customer/invoice', [
            'pageTitle' => 'Invoice #' . $rentalId,
            'rental' => $rental,
            'isFullWidth' => true // Hide standard layout elements if needed
        ]);
    }
}
?>
