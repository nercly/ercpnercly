<?php
namespace App\Core;

class Controller {
    // Load model
    public function model($model) {
        $modelClass = 'App\\Models\\' . $model;
        return new $modelClass();
    }

    // Load view
    public function view($view, $data = []) {
        if (file_exists(__DIR__ . '/../../views/' . $view . '.php')) {
            require_once __DIR__ . '/../../views/' . $view . '.php';
        } else {
            die('View does not exist');
        }
    }

    // JSON response for API
    public function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
