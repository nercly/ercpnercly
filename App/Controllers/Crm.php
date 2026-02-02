<?php
namespace App\Controllers;

use App\Core\Controller;

class Crm extends Controller {
    public function __construct() {
        $this->customerModel = $this->model('Customer');
    }

    public function index() {
        $customers = $this->customerModel->getCustomers($_SESSION['tenant_id']);
        $data = [
            'title' => 'Müşteri Yönetimi - CRM',
            'customers' => $customers
        ];
        $this->view('crm/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'type' => trim($_POST['type']),
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'tax_office' => trim($_POST['tax_office']),
                'tax_number' => trim($_POST['tax_number']),
                'notes' => trim($_POST['notes']),
            ];

            if ($this->customerModel->addCustomer($data)) {
                header('location: ' . URLROOT . '/crm');
            } else {
                die('Bir şeyler ters gitti.');
            }
        } else {
            $data = [
                'title' => 'Yeni Müşteri Ekle'
            ];
            $this->view('crm/add', $data);
        }
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $data = [
                'id' => $id,
                'type' => trim($_POST['type']),
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'tax_office' => trim($_POST['tax_office']),
                'tax_number' => trim($_POST['tax_number']),
                'notes' => trim($_POST['notes']),
            ];

            if ($this->customerModel->updateCustomer($data)) {
                header('location: ' . URLROOT . '/crm');
            } else {
                die('Bir şeyler ters gitti.');
            }
        } else {
            $customer = $this->customerModel->getCustomerById($id);
            if ($customer->tenant_id != $_SESSION['tenant_id']) {
                header('location: ' . URLROOT . '/crm');
                exit;
            }
            $data = [
                'title' => 'Müşteri Düzenle',
                'customer' => $customer
            ];
            $this->view('crm/edit', $data);
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $customer = $this->customerModel->getCustomerById($id);
            if ($customer->tenant_id != $_SESSION['tenant_id']) {
                header('location: ' . URLROOT . '/crm');
                exit;
            }
            if ($this->customerModel->deleteCustomer($id)) {
                header('location: ' . URLROOT . '/crm');
            } else {
                die('Bir şeyler ters gitti.');
            }
        } else {
            header('location: ' . URLROOT . '/crm');
        }
    }
}
