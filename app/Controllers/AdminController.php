<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\User;

class AdminController extends Controller {
    private $carModel;
    private $rentalModel;
    private $userModel;

    public function __construct() {
        requireRole('admin');
        $this->carModel = new Car();
        $this->rentalModel = new Rental();
        $this->userModel = new User();
    }

    public function dashboard() {
        $stats = [
            'total_cars' => $this->carModel->countAll(),
            'available_cars' => count($this->carModel->getAvailableCars()),
            'total_users' => $this->userModel->countAll(),
            'total_customers' => $this->userModel->countByRole('customer'),
            'total_rentals' => $this->rentalModel->countAll(),
            'pending_rentals' => $this->rentalModel->countByStatus(['pending']),
            'ongoing_rentals' => $this->rentalModel->countByStatus(['approved', 'ongoing']),
            'total_revenue' => $this->rentalModel->sumCompletedEarnings()
        ];
        
        $recentRentals = $this->rentalModel->getRecentRentals(5);

        // Pre-populate last 6 months (oldest first) for stable charts even with 0 data
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthKey = date('Y-m', strtotime("-$i months"));
            $monthName = date('M Y', strtotime("-$i months"));
            $monthlyStats[$monthKey] = [
                'month_key' => $monthKey,
                'month_name' => $monthName,
                'total_rentals' => 0,
                'revenue' => 0.0
            ];
        }

        // Merge with database results
        $dbStats = $this->rentalModel->getMonthlyStats(6);
        foreach ($dbStats as $row) {
            $key = $row['month_key'];
            if (isset($monthlyStats[$key])) {
                $monthlyStats[$key]['total_rentals'] = (int)$row['total_rentals'];
                $monthlyStats[$key]['revenue'] = (float)$row['revenue'];
            }
        }
        $monthlyStats = array_values($monthlyStats);

        $this->view('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard',
            'stats' => $stats,
            'recentRentals' => $recentRentals,
            'monthlyStats' => $monthlyStats
        ]);
    }

    /**
     * List all rentals for management
     */
    public function rentals() {
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $rentals = $this->rentalModel->getAllWithDetails($search, $status);

        $this->view('admin/rentals/index', [
            'pageTitle' => 'Manage Rentals',
            'rentals' => $rentals,
            'search' => $search,
            'status' => $status
        ]);
    }

    /**
     * Handle rental status updates
     */
    public function updateRentalStatus() {
        $rentalId = intval($_POST['rental_id'] ?? 0);
        $newStatus = $_POST['status'] ?? '';

        $allowedStatuses = ['pending', 'approved', 'ongoing', 'completed', 'cancelled'];
        if (!in_array($newStatus, $allowedStatuses)) {
            setFlashMessage('error', 'Invalid status.');
            $this->redirect('/admin/rentals');
        }

        $rental = $this->rentalModel->findById($rentalId);
        if (!$rental) {
            setFlashMessage('error', 'Rental not found.');
            $this->redirect('/admin/rentals');
        }

        // Validate status transition
        $currentStatus = $rental['status'];
        $validTransitions = [
            'pending' => ['approved', 'cancelled'],
            'approved' => ['ongoing', 'cancelled'],
            'ongoing' => ['completed'],
            'completed' => [],
            'cancelled' => []
        ];

        if (!in_array($newStatus, $validTransitions[$currentStatus] ?? [])) {
            setFlashMessage('error', 'Invalid status transition.');
            $this->redirect('/admin/rentals');
        }

        if ($this->rentalModel->updateStatusWithCarUpdate($rentalId, $newStatus, $rental['car_id'])) {
            $statusLabels = [
                'approved' => 'approved',
                'ongoing' => 'started',
                'completed' => 'completed',
                'cancelled' => 'cancelled'
            ];
            setFlashMessage('success', 'Rental has been ' . ($statusLabels[$newStatus] ?? 'updated') . '!');
        } else {
            setFlashMessage('error', 'Failed to update rental status.');
        }

        $this->redirect('/admin/rentals');
    }

    /**
     * Handle payment verification/rejection
     */
    public function updatePaymentStatus() {
        $rentalId = intval($_POST['rental_id'] ?? 0);
        $action = $_POST['action'] ?? ''; // 'verify' or 'reject'

        $rental = $this->rentalModel->findById($rentalId);
        if (!$rental) {
            setFlashMessage('error', 'Rental not found.');
            $this->redirect('/admin/rentals');
        }

        if ($action === 'verify') {
            if ($rental['payment_status'] === 'pending') {
                if ($this->rentalModel->verifyPayment($rentalId, 'paid', 'approved', $rental['car_id'])) {
                    setFlashMessage('success', 'Pembayaran berhasil diverifikasi. Rental otomatis disetujui!');
                } else {
                    setFlashMessage('error', 'Gagal memverifikasi pembayaran.');
                }
            } else {
                setFlashMessage('error', 'Pembayaran tidak berstatus Pending Verification.');
            }
        } elseif ($action === 'reject') {
            if ($rental['payment_status'] === 'pending') {
                // Get proof filename to delete
                $proofFile = $rental['payment_proof'];
                if ($this->rentalModel->rejectPayment($rentalId)) {
                    // Delete the file from local assets
                    if ($proofFile && file_exists('assets/images/payments/' . $proofFile)) {
                        unlink('assets/images/payments/' . $proofFile);
                    }
                    setFlashMessage('success', 'Bukti pembayaran ditolak. Status pembayaran diatur kembali ke Unpaid.');
                } else {
                    setFlashMessage('error', 'Gagal menolak pembayaran.');
                }
            } else {
                setFlashMessage('error', 'Pembayaran tidak berstatus Pending Verification.');
            }
        } else {
            setFlashMessage('error', 'Aksi tidak valid.');
        }

        $this->redirect('/admin/rentals');
    }

    /**
     * Show reports and print earnings summary for Admin
     */
    public function report() {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');
        $status = $_GET['status'] ?? '';
        $paymentStatus = $_GET['payment_status'] ?? '';
        $carId = $_GET['car_id'] ?? '';

        $reportData = $this->rentalModel->getDetailedReport($startDate, $endDate, $status, $paymentStatus, $carId);
        $cars = $this->carModel->getAll();

        // Calculate totals
        $totalRevenue = array_sum(array_map(fn($r) => $r['status'] === 'completed' ? $r['total_price'] : 0, $reportData));
        $totalTransactions = count($reportData);
        $completedCount = count(array_filter($reportData, fn($r) => $r['status'] === 'completed'));
        $unpaidCount = count(array_filter($reportData, fn($r) => $r['payment_status'] === 'unpaid'));
        $pendingPaymentCount = count(array_filter($reportData, fn($r) => $r['payment_status'] === 'pending'));

        $this->view('admin/report', [
            'pageTitle' => 'Laporan Transaksi',
            'reportData' => $reportData,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status,
            'paymentStatus' => $paymentStatus,
            'carId' => $carId,
            'cars' => $cars,
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $totalTransactions,
            'completedCount' => $completedCount,
            'unpaidCount' => $unpaidCount,
            'pendingPaymentCount' => $pendingPaymentCount
        ]);
    }

    /**
     * Export reports to CSV/Excel for Admin
     */
    public function exportReport() {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');
        $status = $_GET['status'] ?? '';
        $paymentStatus = $_GET['payment_status'] ?? '';
        $carId = $_GET['car_id'] ?? '';

        $reportData = $this->rentalModel->getDetailedReport($startDate, $endDate, $status, $paymentStatus, $carId);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_Transaksi_' . $startDate . '_sampai_' . $endDate . '.csv');

        $output = fopen('php://output', 'w');
        
        fputcsv($output, ['ID', 'Pelanggan', 'Email', 'Armada', 'Plat Nomor', 'Tanggal Mulai', 'Tanggal Selesai', 'Total Harga', 'Status Pembayaran', 'Status Rental']);

        foreach ($reportData as $row) {
            fputcsv($output, [
                $row['id'],
                $row['customer_name'],
                $row['customer_email'],
                $row['brand'] . ' ' . $row['model'],
                $row['plate_number'],
                $row['start_date'],
                $row['end_date'],
                $row['total_price'],
                $row['payment_status'],
                $row['status']
            ]);
        }
        
        fclose($output);
        exit();
    }
}
?>
