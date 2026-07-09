<?php
namespace App\Core;

class Router {
    private $routes = [];

    /**
     * Add a route to the routing table
     * @param string $method HTTP method (GET, POST)
     * @param string $path URL path (e.g., '/', '/login')
     * @param string $handler Controller and action string (e.g., 'AuthController@login')
     */
    public function add($method, $path, $handler) {
        // Convert route parameter placeholders to regex pattern
        // e.g. /admin/cars/edit/{id} -> #^/admin/cars/edit/(?P<id>[^/]+)$#
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . rtrim($pattern, '/') . '/?$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    /**
     * Dispatch the route
     * @param string $url The requested URL route
     * @param string $method The HTTP request method
     */
    public function dispatch($url, $method) {
        // Strip query string if exists
        if (($pos = strpos($url, '?')) !== false) {
            $url = substr($url, 0, $pos);
        }
        
        $url = '/' . trim($url, '/');
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $url, $matches)) {
                // Extract params (keys that are strings)
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                // Parse handler
                list($controllerClass, $action) = explode('@', $route['handler']);
                $controllerClass = "App\\Controllers\\" . $controllerClass;

                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $action)) {
                        // Pass params to action method
                        call_user_func_array([$controller, $action], [$params]);
                        return;
                    } else {
                        throw new \Exception("Action method $action not found in controller $controllerClass");
                    }
                } else {
                    throw new \Exception("Controller class $controllerClass not found");
                }
            }
        }

        // Route not found
        $this->render404();
    }

    private function render404() {
        http_response_code(404);
        $pageTitle = 'Page Not Found';
        require_once __DIR__ . '/../Views/layout/header.php';
        echo '<div class="text-center py-5">';
        echo '  <i class="bi bi-exclamation-triangle text-warning" style="font-size: 4rem;"></i>';
        echo '  <h1 class="mt-3">404 - Page Not Found</h1>';
        echo '  <p class="text-muted">The page you are looking for does not exist or has been moved.</p>';
        echo '  <a href="' . BASE_URL . '/" class="btn btn-primary mt-3"><i class="bi bi-house-door me-1"></i>Back to Home</a>';
        echo '</div>';
        require_once __DIR__ . '/../Views/layout/footer.php';
        exit();
    }
}
?>
