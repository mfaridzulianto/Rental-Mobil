<?php
/**
 * Bootstrap & Main Router Entry Point
 * Car Rental Application
 */

// Register PSR-4 Autoloading for App namespace
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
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

// Load global configuration and database
require_once __DIR__ . '/config/config.php';

// Load legacy authentication checks and helper functions globally
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/helpers.php';

// Pass the database connection to the base Model
\App\Core\Model::setDB($pdo);

// Initialize MVC Router
$router = new \App\Core\Router();

// --------------------------------------------------------
// ROUTE DEFINITIONS
// --------------------------------------------------------

// Landing / Home page
$router->add('GET', '/', 'HomeController@index');

// Authentication routes
$router->add('GET',  '/login',    'AuthController@showLogin');
$router->add('POST', '/login',    'AuthController@login');
$router->add('GET',  '/register', 'AuthController@showRegister');
$router->add('POST', '/register', 'AuthController@register');
$router->add('GET',  '/logout',   'AuthController@logout');

// Forgot / Reset Password
$router->add('GET',  '/forgot-password', 'AuthController@showForgotPassword');
$router->add('POST', '/forgot-password', 'AuthController@forgotPassword');
$router->add('GET',  '/reset-password',  'AuthController@showResetPassword');
$router->add('POST', '/reset-password',  'AuthController@resetPassword');

// User Profile routes
$router->add('GET', '/profile', 'AuthController@showProfile');
$router->add('POST', '/profile/update', 'AuthController@updateProfile');
$router->add('POST', '/profile/password', 'AuthController@updatePassword');
$router->add('POST', '/profile/photo', 'AuthController@uploadProfilePhoto');
$router->add('POST', '/profile/documents', 'AuthController@uploadDocuments');

// Customer routes
$router->add('GET', '/customer/cars', 'CustomerController@cars');
$router->add('GET', '/customer/cars/{id}', 'CustomerController@carDetail');
$router->add('GET', '/customer/rentals', 'CustomerController@rentals');
$router->add('GET', '/customer/rentals/available-drivers', 'CustomerController@getAvailableDrivers');
$router->add('POST', '/customer/rentals/check-promo',      'CustomerController@checkPromo');
$router->add('POST', '/customer/rentals', 'CustomerController@createRental');
$router->add('POST', '/customer/rentals/cancel', 'CustomerController@cancelRental');
$router->add('POST', '/customer/rentals/upload-payment', 'CustomerController@uploadPayment');
$router->add('POST', '/customer/rentals/review',         'CustomerController@submitReview');
$router->add('GET', '/customer/rentals/invoice/{id}',    'CustomerController@invoice');

// Admin routes
$router->add('GET', '/admin/dashboard', 'AdminController@dashboard');
$router->add('GET', '/admin/rentals', 'AdminController@rentals');
$router->add('POST', '/admin/rentals/update-status', 'AdminController@updateRentalStatus');
$router->add('POST', '/admin/rentals/update-payment', 'AdminController@updatePaymentStatus');
$router->add('GET', '/admin/report', 'AdminController@report');
$router->add('GET', '/admin/report/export', 'AdminController@exportReport');
$router->add('GET', '/admin/cars', 'CarAdminController@index');
$router->add('GET', '/admin/cars/create', 'CarAdminController@create');
$router->add('POST', '/admin/cars/create', 'CarAdminController@store');
$router->add('GET', '/admin/cars/create-model', 'CarAdminController@createModel');
$router->add('POST', '/admin/cars/create-model', 'CarAdminController@storeModel');
$router->add('GET',  '/admin/cars/edit/{id}',    'CarAdminController@edit');
$router->add('POST', '/admin/cars/edit/{id}',    'CarAdminController@update');
$router->add('POST', '/admin/cars/delete/{id}',  'CarAdminController@delete');
$router->add('GET', '/admin/users', 'UserAdminController@index');
$router->add('GET', '/admin/users/create', 'UserAdminController@create');
$router->add('POST', '/admin/users/create', 'UserAdminController@store');
$router->add('GET', '/admin/users/edit/{id}', 'UserAdminController@edit');
$router->add('POST', '/admin/users/edit/{id}', 'UserAdminController@update');
$router->add('POST', '/admin/users/delete/{id}', 'UserAdminController@delete');

// Admin Bank Account routes
$router->add('GET',  '/admin/bank-accounts',              'BankAccountAdminController@index');
$router->add('GET',  '/admin/bank-accounts/create',       'BankAccountAdminController@create');
$router->add('POST', '/admin/bank-accounts/create',       'BankAccountAdminController@store');
$router->add('GET',  '/admin/bank-accounts/edit/{id}',    'BankAccountAdminController@edit');
$router->add('POST', '/admin/bank-accounts/edit/{id}',    'BankAccountAdminController@update');
$router->add('POST', '/admin/bank-accounts/delete/{id}',  'BankAccountAdminController@delete');
$router->add('POST', '/admin/bank-accounts/toggle/{id}',  'BankAccountAdminController@toggle');

// Admin Driver routes
$router->add('GET',  '/admin/drivers',              'DriverAdminController@index');
$router->add('GET',  '/admin/drivers/create',       'DriverAdminController@create');
$router->add('POST', '/admin/drivers/create',       'DriverAdminController@store');
$router->add('GET',  '/admin/drivers/edit/{id}',    'DriverAdminController@edit');
$router->add('POST', '/admin/drivers/edit/{id}',    'DriverAdminController@update');
$router->add('POST', '/admin/drivers/delete/{id}',  'DriverAdminController@delete');

// Admin Return routes
$router->add('GET',  '/admin/returns',                   'ReturnAdminController@index');
$router->add('GET',  '/admin/returns/create/{rental_id}', 'ReturnAdminController@create');
$router->add('POST', '/admin/returns/create',            'ReturnAdminController@store');

// Admin Promo routes
$router->add('GET',  '/admin/promos',              'PromoAdminController@index');
$router->add('GET',  '/admin/promos/create',       'PromoAdminController@create');
$router->add('POST', '/admin/promos/create',       'PromoAdminController@store');
$router->add('GET',  '/admin/promos/edit/{id}',    'PromoAdminController@edit');
$router->add('POST', '/admin/promos/edit/{id}',    'PromoAdminController@update');
$router->add('POST', '/admin/promos/delete/{id}',  'PromoAdminController@delete');

// Admin Maintenance routes
$router->add('GET',  '/admin/maintenances',              'MaintenanceAdminController@index');
$router->add('GET',  '/admin/maintenances/create',       'MaintenanceAdminController@create');
$router->add('POST', '/admin/maintenances/create',       'MaintenanceAdminController@store');
$router->add('GET',  '/admin/maintenances/edit/{id}',    'MaintenanceAdminController@edit');
$router->add('POST', '/admin/maintenances/edit/{id}',    'MaintenanceAdminController@update');
$router->add('POST', '/admin/maintenances/delete/{id}',  'MaintenanceAdminController@delete');

// --------------------------------------------------------
// ROUTE DISPATCHING
// --------------------------------------------------------
$route = $_GET['route'] ?? '';
$router->dispatch($route, $_SERVER['REQUEST_METHOD']);
?>
