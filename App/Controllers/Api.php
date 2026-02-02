<?php
namespace App\Controllers;

use App\Core\Controller;

class Api extends Controller {
    public function __construct() {
        $this->customerModel = $this->model('Customer');
        $this->productModel = $this->model('Product');
        $this->invoiceModel = $this->model('Invoice');
        $this->proposalModel = $this->model('Proposal');
    }

    public function customers() {
        $customers = $this->customerModel->getCustomers($_SESSION['tenant_id']);
        $this->json($customers);
    }

    public function products() {
        $products = $this->productModel->getProducts($_SESSION['tenant_id']);
        $this->json($products);
    }

    public function invoices() {
        $invoices = $this->invoiceModel->getInvoices($_SESSION['tenant_id']);
        $this->json($invoices);
    }

    public function proposals() {
        $proposals = $this->proposalModel->getProposals($_SESSION['tenant_id']);
        $this->json($proposals);
    }

    public function dashboard_stats() {
        $summary = $this->model('Transaction')->getSummary($_SESSION['tenant_id']);
        $customers_count = count($this->customerModel->getCustomers($_SESSION['tenant_id']));

        $stats = [
            'customers' => $customers_count,
            'income' => $summary->total_income ?? 0,
            'expense' => $summary->total_expense ?? 0,
            'balance' => ($summary->total_income ?? 0) - ($summary->total_expense ?? 0)
        ];
        $this->json($stats);
    }
}
