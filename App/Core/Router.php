<?php
namespace App\Core;

class Router {
    protected $currentController = 'Dashboard';
    protected $currentMethod = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->getUrl();

        // Look in controllers for first value
        if (isset($url[0])) {
            if (file_exists(__DIR__ . '/../Controllers/' . ucwords($url[0]) . '.php')) {
                $this->currentController = ucwords($url[0]);
                unset($url[0]);
            }
        }

        // Authentication Check
        if ($this->currentController !== 'Auth') {
            if (!isLoggedIn()) {
                // If it's an API request, return JSON
                if ($this->currentController === 'Api') {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['error' => 'Unauthorized']);
                    exit;
                }
                header('location: ' . URLROOT . '/auth/login');
                exit;
            }
        }

        // Require the controller
        require_once __DIR__ . '/../Controllers/' . $this->currentController . '.php';
        $controllerClass = 'App\\Controllers\\' . $this->currentController;
        $this->currentController = new $controllerClass;

        // Check for second part of url
        if (isset($url[1])) {
            if (method_exists($this->currentController, $url[1])) {
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // Get params
        $this->params = $url ? array_values($url) : [];

        // Call a callback with array of params
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}
