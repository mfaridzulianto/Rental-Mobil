<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Rental;
use App\Models\VehicleReturn;

class ReturnAdminController extends Controller {
    private $rentalModel;
    private $returnModel;

    public function __construct() {
        requireRole('admin');
        $this->rentalModel = new Rental();
        $this->returnModel = new VehicleReturn();
    }

    /**
     * List all returns
     */
    public function index() {
        $search = $_GET['search'] ?? '';
        $returns = $this->returnModel->getAll($search);

        $this->view('admin/returns/index', [
            'pageTitle' => 'Kelola Pengembalian',
            'returns'   => $returns,
            'search'    => $search
        ]);
    }

    /**
     * Show form to create return record
     */
    public function create($params = []) {
        $rentalId = intval($params['rental_id'] ?? 0);
        $rental = $this->rentalModel->findById($rentalId);

        if (!$rental) {
            setFlashMessage('error', 'Rental tidak ditemukan.');
            $this->redirect('/admin/rentals');
        }

        // Verify status is approved or ongoing (only active rentals can be returned)
        if (!in_array($rental['status'], ['approved', 'ongoing'])) {
            setFlashMessage('error', 'Hanya sewa aktif (Approved/Ongoing) yang bisa diproses pengembaliannya.');
            $this->redirect('/admin/rentals');
        }

        // Check if already returned to prevent double entry
        if ($this->returnModel->findByRentalId($rentalId)) {
            setFlashMessage('error', 'Pengembalian untuk sewa ini sudah dicatat.');
            $this->redirect('/admin/returns');
        }

        // Load car details to show rates
        $carModel = new \App\Models\Car();
        $car = $carModel->findById($rental['car_id']);

        // Default actual return date is today
        $today = date('Y-m-d');
        
        // Calculate late days
        $endDate = $rental['end_date'];
        $lateDays = 0;
        $lateFine = 0.00;

        if ($today > $endDate) {
            $end = new \DateTime($endDate);
            $actual = new \DateTime($today);
            $lateDays = $end->diff($actual)->days;
            // Overtime fine is car price per day per late day
            $lateFine = $lateDays * floatval($car['price_per_day']);
        }

        $this->view('admin/returns/create', [
            'pageTitle'          => 'Proses Pengembalian Mobil',
            'rental'             => $rental,
            'car'                => $car,
            'today'              => $today,
            'lateDays'           => $lateDays,
            'lateFine'           => $lateFine,
            'pricePerDay'        => $car['price_per_day']
        ]);
    }

    /**
     * Store return details and complete rental
     */
    public function store() {
        $rentalId         = intval($_POST['rental_id'] ?? 0);
        $actualReturnDate = $_POST['actual_return_date'] ?? date('Y-m-d');
        $endMileage       = intval($_POST['end_mileage'] ?? 0);
        $fuelLevel        = intval($_POST['fuel_level'] ?? 100);
        $conditionDesc    = trim($_POST['condition_desc'] ?? 'Baik');
        
        $lateDays         = intval($_POST['late_days'] ?? 0);
        $lateFine         = floatval($_POST['late_fine'] ?? 0);
        $damageFine       = floatval($_POST['damage_fine'] ?? 0);
        $fuelFine         = floatval($_POST['fuel_fine'] ?? 0);
        $fineReason       = trim($_POST['fine_reason'] ?? '');

        // Validate rental
        $rental = $this->rentalModel->findById($rentalId);
        if (!$rental || !in_array($rental['status'], ['approved', 'ongoing'])) {
            setFlashMessage('error', 'Rental tidak valid untuk diproses pengembalian.');
            $this->redirect('/admin/rentals');
        }

        if (empty($actualReturnDate) || $endMileage <= 0) {
            setFlashMessage('error', 'Harap isi kilometer akhir dan tanggal pengembalian dengan benar.');
            $this->redirect("/admin/returns/create/$rentalId");
        }

        // Calculate total fine
        $totalFine = $lateFine + $damageFine + $fuelFine;

        if ($this->returnModel->create(
            $rentalId,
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
        )) {
            setFlashMessage('success', 'Pengembalian mobil berhasil dicatat! Transaksi selesai.');
            $this->redirect('/admin/returns');
        } else {
            setFlashMessage('error', 'Gagal mencatat pengembalian mobil.');
            $this->redirect("/admin/returns/create/$rentalId");
        }
    }
}
?>
