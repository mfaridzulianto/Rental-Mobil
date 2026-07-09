<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;
use App\Models\Maintenance;

class MaintenanceAdminController extends Controller {
    private $maintenanceModel;
    private $carModel;

    public function __construct() {
        requireRole('admin');
        $this->maintenanceModel = new Maintenance();
        $this->carModel = new Car();
    }

    /**
     * List all maintenance logs
     */
    public function index() {
        $search = $_GET['search'] ?? '';
        $maintenances = $this->maintenanceModel->getAll($search);

        $this->view('admin/maintenances/index', [
            'pageTitle'    => 'Maintenance Kendaraan',
            'maintenances' => $maintenances,
            'search'       => $search
        ]);
    }

    /**
     * Show create form
     */
    public function create() {
        $cars = $this->carModel->getAll(); // Load all car units

        $this->view('admin/maintenances/create', [
            'pageTitle' => 'Catat Maintenance Baru',
            'cars'      => $cars
        ]);
    }

    /**
     * Store new maintenance log in DB
     */
    public function store() {
        $carId           = intval($_POST['car_id'] ?? 0);
        $maintenanceDate = $_POST['maintenance_date'] ?? date('Y-m-d');
        $type            = trim($_POST['type'] ?? '');
        $description     = trim($_POST['description'] ?? '');
        $cost            = floatval($_POST['cost'] ?? 0);
        $error           = '';

        if (!$carId || empty($type) || empty($description) || $cost <= 0) {
            $error = 'Semua kolom wajib diisi dengan benar.';
        } else {
            // Check if car unit exists
            $car = $this->carModel->findById($carId);
            if (!$car) {
                $error = 'Unit mobil tidak ditemukan.';
            } else {
                if ($this->maintenanceModel->create($carId, $maintenanceDate, $type, $description, $cost)) {
                    setFlashMessage('success', 'Catatan maintenance berhasil disimpan!');
                    $this->redirect('/admin/maintenances');
                } else {
                    $error = 'Gagal menyimpan catatan maintenance.';
                }
            }
        }

        $cars = $this->carModel->getAll();
        $this->view('admin/maintenances/create', [
            'pageTitle'        => 'Catat Maintenance Baru',
            'error'            => $error,
            'cars'             => $cars,
            'car_id'           => $carId,
            'maintenance_date' => $maintenanceDate,
            'type'             => $type,
            'description'      => $description,
            'cost'             => $cost
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($params = []) {
        $id = intval($params['id'] ?? 0);
        $maintenance = $this->maintenanceModel->findById($id);

        if (!$maintenance) {
            setFlashMessage('error', 'Catatan maintenance tidak ditemukan.');
            $this->redirect('/admin/maintenances');
        }

        $cars = $this->carModel->getAll();

        $this->view('admin/maintenances/edit', [
            'pageTitle'   => 'Edit Catatan Maintenance',
            'maintenance' => $maintenance,
            'cars'        => $cars
        ]);
    }

    /**
     * Update maintenance log in DB
     */
    public function update($params = []) {
        $id = intval($params['id'] ?? 0);
        $maintenance = $this->maintenanceModel->findById($id);

        if (!$maintenance) {
            setFlashMessage('error', 'Catatan maintenance tidak ditemukan.');
            $this->redirect('/admin/maintenances');
        }

        $carId           = intval($_POST['car_id'] ?? 0);
        $maintenanceDate = $_POST['maintenance_date'] ?? date('Y-m-d');
        $type            = trim($_POST['type'] ?? '');
        $description     = trim($_POST['description'] ?? '');
        $cost            = floatval($_POST['cost'] ?? 0);
        $error           = '';

        if (!$carId || empty($type) || empty($description) || $cost <= 0) {
            $error = 'Semua kolom wajib diisi dengan benar.';
        } else {
            $car = $this->carModel->findById($carId);
            if (!$car) {
                $error = 'Unit mobil tidak ditemukan.';
            } else {
                if ($this->maintenanceModel->update($id, $carId, $maintenanceDate, $type, $description, $cost)) {
                    setFlashMessage('success', 'Catatan maintenance berhasil diperbarui!');
                    $this->redirect('/admin/maintenances');
                } else {
                    $error = 'Gagal memperbarui catatan maintenance.';
                }
            }
        }

        $cars = $this->carModel->getAll();
        $maintenance['car_id']           = $carId;
        $maintenance['maintenance_date'] = $maintenanceDate;
        $maintenance['type']             = $type;
        $maintenance['description']      = $description;
        $maintenance['cost']             = $cost;

        $this->view('admin/maintenances/edit', [
            'pageTitle'   => 'Edit Catatan Maintenance',
            'maintenance' => $maintenance,
            'cars'        => $cars,
            'error'       => $error
        ]);
    }

    /**
     * Delete maintenance log
     */
    public function delete($params = []) {
        $id = intval($params['id'] ?? 0);

        if ($this->maintenanceModel->delete($id)) {
            setFlashMessage('success', 'Catatan maintenance berhasil dihapus.');
        } else {
            setFlashMessage('error', 'Gagal menghapus catatan maintenance.');
        }
        $this->redirect('/admin/maintenances');
    }
}
?>
