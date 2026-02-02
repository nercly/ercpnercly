<?php
namespace App\Controllers;

use App\Core\Controller;

class Visitors extends Controller {
    public function __construct() {
        $this->visitorModel = $this->model('Visitor');
    }

    public function index() {
        $visitors = $this->visitorModel->getVisitors($_SESSION['tenant_id']);
        $data = [
            'title' => 'Ziyaretçi Yönetimi',
            'visitors' => $visitors
        ];
        $this->view('visitors/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);
            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'name' => $_POST['name'],
                'company' => $_POST['company'],
                'purpose' => $_POST['purpose'],
                'entry_time' => date('Y-m-d H:i:s')
            ];
            $this->visitorModel->addVisitor($data);
            header('location: ' . URLROOT . '/visitors');
        }
    }

    public function exit($id) {
        $this->visitorModel->updateExitTime($id, date('Y-m-d H:i:s'));
        header('location: ' . URLROOT . '/visitors');
    }
}
