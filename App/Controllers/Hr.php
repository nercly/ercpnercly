<?php
namespace App\Controllers;

use App\Core\Controller;

class Hr extends Controller {
    public function __construct() {
        $this->hrModel = $this->model('Hr');
        $this->userModel = $this->model('User');
    }

    public function index() {
        // Main HR Dashboard or Leaves
        $leaves = $this->hrModel->getLeaves($_SESSION['tenant_id']);
        $data = [
            'title' => 'İK - İzin Yönetimi',
            'leaves' => $leaves
        ];
        $this->view('hr/index', $data);
    }

    public function leave_add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'user_id' => $_SESSION['user_id'], // Self request
                'type' => $_POST['type'],
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'reason' => $_POST['reason']
            ];

            if ($this->hrModel->addLeave($data)) {
                header('location: ' . URLROOT . '/hr');
            }
        } else {
            $data = [
                'title' => 'İzin Talebi Oluştur'
            ];
            $this->view('hr/leave_add', $data);
        }
    }

    public function payroll() {
        $payroll = $this->hrModel->getPayroll($_SESSION['tenant_id']);
        $data = [
            'title' => 'İK - Maaş & Bordro',
            'payroll' => $payroll
        ];
        $this->view('hr/payroll', $data);
    }

    public function leave_status($id, $status) {
        // Only admin/manager can update
        if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'manager') {
            $this->hrModel->updateLeaveStatus($id, $status);
        }
        header('location: ' . URLROOT . '/hr');
    }
}
