<?php
// Start Session
session_start();

// Load Config
require_once __DIR__ . '/../App/Config/config.php';

// Load Helpers
require_once __DIR__ . '/../App/Helpers/session_helper.php';

// Autoload Core Libraries
spl_autoload_register(function($className) {
    $className = str_replace('\\', '/', $className);
    $file = __DIR__ . '/../' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Initialize Router
$init = new App\Core\Router();
