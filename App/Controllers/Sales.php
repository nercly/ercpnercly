<?php
namespace App\Controllers;

use App\Core\Controller;

class Sales extends Controller {
    public function __construct() {
        $this->proposalModel = $this->model('Proposal');
        $this->customerModel = $this->model('Customer');
    }

    public function index() {
        $proposals = $this->proposalModel->getProposals($_SESSION['tenant_id']);
        $data = [
            'title' => 'Satış & Teklif Yönetimi',
            'proposals' => $proposals
        ];
        $this->view('sales/index', $data);
    }

    public function create_proposal() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);
            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'customer_id' => $_POST['customer_id'],
                'total_amount' => $_POST['total_amount'],
                'status' => 'sent',
                'valid_until' => $_POST['valid_until']
            ];

            if ($this->proposalModel->addProposal($data)) {
                header('location: ' . URLROOT . '/sales');
            } else {
                die('Hata.');
            }
        } else {
            $customers = $this->customerModel->getCustomers($_SESSION['tenant_id']);
            $data = [
                'title' => 'Teklif Oluştur',
                'customers' => $customers
            ];
            $this->view('sales/create_proposal', $data);
        }
    }

    public function status($id, $status) {
        if ($this->proposalModel->updateStatus($id, $status)) {
            header('location: ' . URLROOT . '/sales');
        }
    }
}
