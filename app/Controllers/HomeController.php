<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;
use App\Models\CarModel;

class HomeController extends Controller {
    public function index() {
        // Redirect based on login status and role
        if (isLoggedIn()) {
            $role = getCurrentUserRole();
            switch ($role) {
                case 'admin':
                    $this->redirect('/admin/dashboard');
                    break;
                case 'customer':
                    $this->redirect('/customer/cars');
                    break;
            }
        }

        // Fetch featured cars for showcase
        $carModel    = new Car();
        $featuredCars = $carModel->getAvailableCars();
        // Limit to 6 and pick varied ones
        $featuredCars = array_slice($featuredCars, 0, 6);

        $this->view('landing', [
            'pageTitle'    => 'Rental Mobil Tangsel - Sewa Mobil Terpercaya',
            'isFullWidth'  => true,
            'featuredCars' => $featuredCars,
        ]);
    }
}
?>
