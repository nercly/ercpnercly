<?php
namespace App\Controllers;

use App\Core\Controller;

class Payment extends Controller {
    public function __construct() {
        $this->invoiceModel = $this->model('Invoice');
    }

    public function index() {
        // List payment links or POS status
        $data = [
            'title' => 'Ödeme & Sanal POS'
        ];
        $this->view('payment/index', $data);
    }

    public function create_link() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);
            $amount = $_POST['amount'];
            $token = bin2hex(random_bytes(16));

            // In a real app, store this link in a table
            $link = URLROOT . "/payment/pay/" . $token;

            $data = [
                'title' => 'Ödeme Linki Oluşturuldu',
                'link' => $link,
                'amount' => $amount
            ];
            $this->view('payment/link_result', $data);
        } else {
            $data = [
                'title' => 'Ödeme Linki Oluştur'
            ];
            $this->view('payment/create_link', $data);
        }
    }

    public function pay($token) {
        // Customer view for payment
        $data = [
            'title' => 'Güvenli Ödeme Sayfası',
            'token' => $token
        ];
        $this->view('payment/checkout', $data);
    }

    public function process_pos() {
        // Mock POS processing
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Simulate success
            $data = [
                'status' => 'success',
                'message' => 'Ödeme başarıyla alındı.'
            ];
            $this->json($data);
        }
    }
}
