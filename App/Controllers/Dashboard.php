<?php
namespace App\Controllers;

use App\Core\Controller;

class Dashboard extends Controller {
    public function index() {
        // Fetch real data from models
        $transactionModel = $this->model('Transaction');
        $customerModel = $this->model('Customer');
        $projectModel = $this->model('Project');

        $summary = $transactionModel->getSummary($_SESSION['tenant_id']);
        $customers = $customerModel->getCustomers($_SESSION['tenant_id']);
        $projects = $projectModel->getProjects($_SESSION['tenant_id']);

        // BI & AI Forecasting (Mock)
        $forecasting = [
            'expected_income_next_month' => ($summary->total_income ?? 0) * 1.15,
            'churn_risk_customers' => 2,
            'inventory_optimization_alerts' => 3
        ];

        $data = [
            'title' => 'Dashboard - Arterion ERP',
            'summary' => $summary,
            'customer_count' => count($customers),
            'project_count' => count($projects),
            'forecast' => $forecasting
        ];
        $this->view('dashboard/index', $data);
    }
}
