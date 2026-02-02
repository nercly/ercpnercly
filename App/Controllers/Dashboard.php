<?php
namespace App\Controllers;

use App\Core\Controller;

class Dashboard extends Controller {
    public function index() {
        $data = [
            'title' => 'Dashboard - Arterion ERP'
        ];
        $this->view('dashboard/index', $data);
    }
}
