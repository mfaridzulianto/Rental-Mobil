<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Driver;

class DriverAdminController extends Controller {
    private $driverModel;

    public function __construct() {
        requireRole('admin');
        $this->driverModel = new Driver();
    }

    /**
     * List all drivers
     */
    public function index() {
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        
        $drivers = $this->driverModel->getAll($search, $status);
        $this->view('admin/drivers/index', [
            'pageTitle' => 'Kelola Driver',
            'drivers'   => $drivers,
            'search'    => $search,
            'status'    => $status
        ]);
    }

    /**
     * Show form to create new driver
     */
    public function create() {
        $this->view('admin/drivers/create', [
            'pageTitle' => 'Tambah Driver Baru'
        ]);
    }

    /**
     * Store a new driver in DB
     */
    public function store() {
        $name          = trim($_POST['name'] ?? '');
        $phone         = trim($_POST['phone'] ?? '');
        $licenseNumber = trim($_POST['license_number'] ?? '');
        $address       = trim($_POST['address'] ?? '');
        $dailyRate     = floatval($_POST['daily_rate'] ?? 0);
        $status        = $_POST['status'] ?? 'available';
        $error         = '';

        if (empty($name) || empty($phone) || empty($licenseNumber) || empty($address) || $dailyRate <= 0) {
            $error = 'Semua kolom wajib diisi dengan benar.';
        } else {
            $photoName = null;
            // Handle optional photo upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                $fileType     = $_FILES['photo']['type'];

                if (in_array($fileType, $allowedTypes)) {
                    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                    $photoName = 'driver_' . uniqid() . '.' . $extension;
                    $uploadDir = 'assets/images/drivers/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photoName)) {
                        $photoName = null;
                        $error     = 'Gagal mengunggah foto driver.';
                    }
                } else {
                    $error = 'Format foto tidak valid. Gunakan JPG, PNG, atau WebP.';
                }
            }

            if (!$error) {
                $newDriverId = $this->driverModel->create($name, $phone, $licenseNumber, $address, $dailyRate, $status, $photoName);
                if ($newDriverId > 0) {
                    setFlashMessage('success', 'Driver berhasil ditambahkan!');
                    $this->redirect('/admin/drivers');
                } else {
                    // Cleanup photo if db failed
                    if ($photoName && file_exists('assets/images/drivers/' . $photoName)) {
                        @unlink('assets/images/drivers/' . $photoName);
                    }
                    $error = 'Gagal menyimpan driver ke database.';
                }
            }
        }

        $this->view('admin/drivers/create', [
            'pageTitle'      => 'Tambah Driver Baru',
            'error'          => $error,
            'name'           => $name,
            'phone'          => $phone,
            'license_number' => $licenseNumber,
            'address'        => $address,
            'daily_rate'     => $dailyRate,
            'status'         => $status
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($params = []) {
        $id     = intval($params['id'] ?? 0);
        $driver = $this->driverModel->findById($id);

        if (!$driver) {
            setFlashMessage('error', 'Driver tidak ditemukan.');
            $this->redirect('/admin/drivers');
        }

        $this->view('admin/drivers/edit', [
            'pageTitle' => 'Edit Driver',
            'driver'    => $driver
        ]);
    }

    /**
     * Update driver in DB
     */
    public function update($params = []) {
        $id     = intval($params['id'] ?? 0);
        $driver = $this->driverModel->findById($id);

        if (!$driver) {
            setFlashMessage('error', 'Driver tidak ditemukan.');
            $this->redirect('/admin/drivers');
        }

        $name          = trim($_POST['name'] ?? '');
        $phone         = trim($_POST['phone'] ?? '');
        $licenseNumber = trim($_POST['license_number'] ?? '');
        $address       = trim($_POST['address'] ?? '');
        $dailyRate     = floatval($_POST['daily_rate'] ?? 0);
        $status        = $_POST['status'] ?? 'available';
        $error         = '';

        if (empty($name) || empty($phone) || empty($licenseNumber) || empty($address) || $dailyRate <= 0) {
            $error = 'Semua kolom wajib diisi dengan benar.';
        } else {
            $photoName = $driver['photo']; // Default to old photo

            // Handle new photo upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                $fileType     = $_FILES['photo']['type'];

                if (in_array($fileType, $allowedTypes)) {
                    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                    $newPhotoName = 'driver_' . uniqid() . '.' . $extension;
                    $uploadDir    = 'assets/images/drivers/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $newPhotoName)) {
                        // Delete old photo if exists
                        if ($driver['photo'] && file_exists($uploadDir . $driver['photo'])) {
                            @unlink($uploadDir . $driver['photo']);
                        }
                        $photoName = $newPhotoName;
                    } else {
                        $error = 'Gagal mengunggah foto baru.';
                    }
                } else {
                    $error = 'Format foto tidak valid. Gunakan JPG, PNG, atau WebP.';
                }
            }

            if (!$error) {
                if ($this->driverModel->update($id, $name, $phone, $licenseNumber, $address, $dailyRate, $status, $photoName)) {
                    setFlashMessage('success', 'Data driver berhasil diperbarui!');
                    $this->redirect('/admin/drivers');
                } else {
                    $error = 'Gagal memperbarui data driver di database.';
                }
            }
        }

        // Keep modified values in form
        $driver['name']           = $name;
        $driver['phone']          = $phone;
        $driver['license_number'] = $licenseNumber;
        $driver['address']        = $address;
        $driver['daily_rate']     = $dailyRate;
        $driver['status']         = $status;

        $this->view('admin/drivers/edit', [
            'pageTitle' => 'Edit Driver',
            'driver'    => $driver,
            'error'     => $error
        ]);
    }

    /**
     * Delete driver from DB
     */
    public function delete($params = []) {
        $id     = intval($params['id'] ?? 0);
        $driver = $this->driverModel->findById($id);

        if (!$driver) {
            setFlashMessage('error', 'Driver tidak ditemukan.');
            $this->redirect('/admin/drivers');
        }

        // Verify active rentals dependency
        if ($this->driverModel->hasActiveRentals($id)) {
            setFlashMessage('error', 'Tidak dapat menghapus driver yang sedang terikat sewa aktif.');
            $this->redirect('/admin/drivers');
        }

        if ($this->driverModel->delete($id)) {
            setFlashMessage('success', 'Driver berhasil dihapus!');
        } else {
            setFlashMessage('error', 'Gagal menghapus driver.');
        }

        $this->redirect('/admin/drivers');
    }
}
?>
