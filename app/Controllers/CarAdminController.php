<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\CarModel;

class CarAdminController extends Controller {
    private $carModel;
    private $rentalModel;
    private $carModelSchema;

    public function __construct() {
        requireRole('admin');
        $this->carModel = new Car();
        $this->rentalModel = new Rental();
        $this->carModelSchema = new CarModel();
    }

    /**
     * List all cars
     */
    public function index() {
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        
        $cars = $this->carModel->getAll($search, $status);
        $this->view('admin/cars/index', [
            'pageTitle' => 'Manage Cars',
            'cars' => $cars,
            'search' => $search,
            'status' => $status
        ]);
    }

    /**
     * Show form to create new car unit
     */
    public function create() {
        $models = $this->carModelSchema->getAll();
        $this->view('admin/cars/create', [
            'pageTitle' => 'Add New Car',
            'models' => $models
        ]);
    }
    /**
     * Show form to create new car model specification
     */
    public function createModel() {
        $this->view('admin/cars/create_model', [
            'pageTitle' => 'Tambah Spesifikasi Model Baru'
        ]);
    }

    /**
     * Handle store car model specification submission
     */
    public function storeModel() {
        $brand = trim($_POST['brand'] ?? '');
        $modelName = trim($_POST['model_name'] ?? '');
        $pricePerDay = floatval($_POST['price_per_day'] ?? 0);
        $transmission = $_POST['transmission'] ?? 'manual';
        $seats = intval($_POST['seats'] ?? 5);
        $fuelType = $_POST['fuel_type'] ?? 'Bensin';
        $imageName = null;
        $error = '';

        if (empty($brand) || empty($modelName) || $pricePerDay <= 0) {
            $error = 'Harap isi semua field yang wajib.';
        } else {
            // Handle image upload if provided
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../../assets/images/cars/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
                
                if (in_array($fileExt, $allowedExts)) {
                    $imageName = time() . '_' . uniqid() . '.' . $fileExt;
                    $targetPath = $uploadDir . $imageName;
                    
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                        $error = 'Gagal mengunggah gambar.';
                        $imageName = null;
                    }
                } else {
                    $error = 'Format file tidak didukung (hanya JPG, PNG, WEBP).';
                }
            }
            
            if (!$error) {
                if ($this->carModelSchema->create($brand, $modelName, $pricePerDay, $transmission, $seats, $fuelType, $imageName)) {
                    setFlashMessage('success', 'Spesifikasi model baru berhasil ditambahkan!');
                    $this->redirect('/admin/cars/create'); // redirect back to add car unit form
                } else {
                    $error = 'Gagal menambahkan spesifikasi model.';
                }
            }
        }

        $this->view('admin/cars/create_model', [
            'pageTitle' => 'Tambah Spesifikasi Model Baru',
            'error' => $error,
            'brand' => $brand,
            'model_name' => $modelName,
            'price_per_day' => $pricePerDay,
            'transmission' => $transmission,
            'seats' => $seats,
            'fuel_type' => $fuelType
        ]);
    }
    /**
     * Handle store car unit submission
     */
    public function store() {
        $modelId = intval($_POST['model_id'] ?? 0);
        $plateNumber = trim(strtoupper($_POST['plate_number'] ?? ''));
        $status = $_POST['status'] ?? 'available';
        $error = '';

        if (!$modelId || empty($plateNumber)) {
            $error = 'Please fill in all required fields.';
        } else {
            // Check plate number duplicate
            if ($this->carModel->findByPlateNumber($plateNumber)) {
                $error = 'A car with this plate number already exists.';
            } else {
                if ($this->carModel->create($modelId, $plateNumber, $status)) {
                    setFlashMessage('success', 'Car unit added successfully!');
                    $this->redirect('/admin/cars');
                } else {
                    $error = 'Failed to add car unit. Please try again.';
                }
            }
        }

        $models = $this->carModelSchema->getAll();
        $this->view('admin/cars/create', [
            'pageTitle' => 'Add New Car',
            'error' => $error,
            'models' => $models,
            'model_id' => $modelId,
            'plate_number' => $plateNumber,
            'status' => $status
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($params) {
        $id = intval($params['id'] ?? 0);
        $car = $this->carModel->findById($id);

        if (!$car) {
            setFlashMessage('error', 'Car not found.');
            $this->redirect('/admin/cars');
        }

        $models = $this->carModelSchema->getAll();
        $this->view('admin/cars/edit', [
            'pageTitle' => 'Edit Car',
            'car' => $car,
            'models' => $models
        ]);
    }

    /**
     * Handle update car unit submission
     */
    public function update($params) {
        $id = intval($params['id'] ?? 0);
        $car = $this->carModel->findById($id);

        if (!$car) {
            setFlashMessage('error', 'Car not found.');
            $this->redirect('/admin/cars');
        }

        $modelId = intval($_POST['model_id'] ?? 0);
        $plateNumber = trim(strtoupper($_POST['plate_number'] ?? ''));
        $status = $_POST['status'] ?? 'available';
        $error = '';

        if (!$modelId || empty($plateNumber)) {
            $error = 'Please fill in all required fields.';
        } else {
            // Check plate duplicate excluding this id
            if ($this->carModel->findByPlateNumber($plateNumber, $id)) {
                $error = 'A car with this plate number already exists.';
            } else {
                if ($this->carModel->update($id, $modelId, $plateNumber, $status)) {
                    setFlashMessage('success', 'Car unit updated successfully!');
                    $this->redirect('/admin/cars');
                } else {
                    $error = 'Failed to update car unit. Please try again.';
                }
            }
        }

        // Reload form with input values and errors
        $car['model_id'] = $modelId;
        $car['plate_number'] = $plateNumber;
        $car['status'] = $status;

        $models = $this->carModelSchema->getAll();
        $this->view('admin/cars/edit', [
            'pageTitle' => 'Edit Car',
            'car' => $car,
            'models' => $models,
            'error' => $error
        ]);
    }

    /**
     * Handle delete car unit request
     */
    public function delete($params) {
        $id = intval($params['id'] ?? 0);
        $car = $this->carModel->findById($id);

        if (!$car) {
            setFlashMessage('error', 'Car not found.');
            $this->redirect('/admin/cars');
        }

        // Verify active rentals dependency
        if ($this->rentalModel->hasActiveRentals($id)) {
            setFlashMessage('error', 'Cannot delete car with active rentals.');
            $this->redirect('/admin/cars');
        }

        // Delete database record
        if ($this->carModel->delete($id)) {
            setFlashMessage('success', 'Car unit deleted successfully!');
        } else {
            setFlashMessage('error', 'Failed to delete car unit.');
        }

        $this->redirect('/admin/cars');
    }

}
?>
