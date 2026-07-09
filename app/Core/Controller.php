<?php
namespace App\Core;

class Controller {
    /**
     * Render a view file
     * @param string $view Name of view file under app/Views/ (e.g. 'cars/index')
     * @param array $data Data to extract to the view
     */
    protected function view($view, $data = [], $includeLayout = true) {
        // Extract variables to local scope of the template
        extract($data);
        
        $pageTitle = $data['pageTitle'] ?? 'Car Rental';
        
        // Include header layout if requested
        if ($includeLayout) {
            require_once __DIR__ . '/../Views/layout/header.php';
        }
        
        // Include view template
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            echo "<div class='alert alert-danger'>View file $view not found.</div>";
        }
        
        // Include footer layout if requested
        if ($includeLayout) {
            require_once __DIR__ . '/../Views/layout/footer.php';
        }
    }

    /**
     * Redirect to a URL relative to BASE_URL
     * @param string $url Path to redirect to (e.g. '/login', '/customer/cars')
     */
    protected function redirect($url) {
        header("Location: " . BASE_URL . '/' . ltrim($url, '/'));
        exit();
    }
}
?>
