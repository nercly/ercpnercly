<?php
namespace App\Controllers;

use App\Core\Controller;

class Orders extends Controller {
    public function __construct() {
        $this->orderModel = $this->model('Order');
        $this->customerModel = $this->model('Customer');
    }

    public function index() {
        $orders = $this->orderModel->getOrders($_SESSION['tenant_id']);
        $data = [
            'title' => 'Sipariş Takibi',
            'orders' => $orders
        ];
        $this->view('orders/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'customer_id' => $_POST['customer_id'],
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $_POST['total_amount'],
                'status' => 'pending',
                'shipping_method' => $_POST['shipping_method']
            ];

            if ($this->orderModel->addOrder($data)) {
                header('location: ' . URLROOT . '/orders');
            } else {
                die('Bir hata oluştu.');
            }
        } else {
            $customers = $this->customerModel->getCustomers($_SESSION['tenant_id']);
            $data = [
                'title' => 'Yeni Sipariş Oluştur',
                'customers' => $customers
            ];
            $this->view('orders/add', $data);
        }
    }

    public function update_status($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            if ($this->orderModel->updateStatus($id, $_POST['status'], $_POST['tracking_number'])) {
                header('location: ' . URLROOT . '/orders');
            }
        }
    }
}
