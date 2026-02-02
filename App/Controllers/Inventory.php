<?php
namespace App\Controllers;

use App\Core\Controller;

class Inventory extends Controller {
    public function __construct() {
        $this->productModel = $this->model('Product');
        $this->categoryModel = $this->model('Category');
    }

    public function index() {
        $products = $this->productModel->getProducts($_SESSION['tenant_id']);
        $data = [
            'title' => 'Stok Yönetimi',
            'products' => $products
        ];
        $this->view('inventory/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'category_id' => $_POST['category_id'],
                'sku' => trim($_POST['sku']),
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'price' => trim($_POST['price']),
                'stock_quantity' => trim($_POST['stock_quantity']),
                'min_stock_level' => trim($_POST['min_stock_level']),
                'unit' => trim($_POST['unit']),
            ];

            if ($this->productModel->addProduct($data)) {
                header('location: ' . URLROOT . '/inventory');
            } else {
                die('Hata oluştu.');
            }
        } else {
            $categories = $this->categoryModel->getCategories($_SESSION['tenant_id']);
            $data = [
                'title' => 'Yeni Ürün Ekle',
                'categories' => $categories
            ];
            $this->view('inventory/add', $data);
        }
    }

    public function categories() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || !checkCsrfToken($_POST['csrf_token'])) {
                die('CSRF Token Hatası');
            }
            $_POST = filter_input_array(INPUT_POST, FILTER_DEFAULT);
            $data = [
                'tenant_id' => $_SESSION['tenant_id'],
                'name' => trim($_POST['name'])
            ];
            $this->categoryModel->addCategory($data);
            header('location: ' . URLROOT . '/inventory/categories');
        } else {
            $categories = $this->categoryModel->getCategories($_SESSION['tenant_id']);
            $data = [
                'title' => 'Kategoriler',
                'categories' => $categories
            ];
            $this->view('inventory/categories', $data);
        }
    }
}
