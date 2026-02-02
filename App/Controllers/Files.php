<?php
namespace App\Controllers;

use App\Core\Controller;

class Files extends Controller {
    public function __construct() {
        $this->fileModel = $this->model('FileModel');
    }

    public function index() {
        $files = $this->fileModel->getFiles($_SESSION['tenant_id']);
        $data = [
            'title' => 'Dosya Yönetimi',
            'files' => $files
        ];
        $this->view('files/index', $data);
    }

    public function upload() {
        // Mock upload logic
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'user_id' => $_SESSION['user_id'],
                'related_type' => $_POST['related_type'] ?? null,
                'related_id' => $_POST['related_id'] ?? null,
                'file_name' => 'dokuman_' . time() . '.pdf',
                'file_path' => 'uploads/docs/',
                'file_type' => 'application/pdf',
                'file_size' => 102450
            ];
            $this->fileModel->addFile($data);
            header('location: ' . URLROOT . '/files');
        }
    }
}
