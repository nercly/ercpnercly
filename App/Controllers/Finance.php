<?php
namespace App\Controllers;

use App\Core\Controller;

class Finance extends Controller {
    public function __construct() {
        $this->invoiceModel = $this->model('Invoice');
        $this->transactionModel = $this->model('Transaction');
    }

    public function index() {
        $invoices = $this->invoiceModel->getInvoices($_SESSION['tenant_id']);
        $summary = $this->transactionModel->getSummary($_SESSION['tenant_id']);

        $data = [
            'title' => 'Finans Yönetimi',
            'invoices' => $invoices,
            'summary' => $summary
        ];
        $this->view('finance/index', $data);
    }

    public function transactions() {
        $transactions = $this->transactionModel->getTransactions($_SESSION['tenant_id']);
        $data = [
            'title' => 'Gelir / Gider Hareketleri',
            'transactions' => $transactions
        ];
        $this->view('finance/transactions', $data);
    }

    public function add_transaction() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);
            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'type' => $_POST['type'],
                'category' => $_POST['category'],
                'amount' => $_POST['amount'],
                'description' => $_POST['description'],
                'date' => $_POST['date']
            ];

            if ($this->transactionModel->addTransaction($data)) {
                header('location: ' . URLROOT . '/finance/transactions');
            }
        }
    }

    public function e_invoice($id) {
        // Mock E-Invoice API Call
        $invoice = $this->invoiceModel->getInvoices($_SESSION['tenant_id']); // Simple fetch for demo

        // Simulating API response
        $api_response = [
            'status' => 'success',
            'invoice_id' => $id,
            'uuid' => '550e8400-e29b-41d4-a716-446655440000',
            'message' => 'E-Fatura başarıyla GİB sistemine gönderildi.'
        ];

        $data = [
            'title' => 'E-Fatura Durumu',
            'response' => $api_response
        ];
        $this->view('finance/e_invoice_status', $data);
    }
}
