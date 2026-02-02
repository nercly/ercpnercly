<?php
namespace App\Models;

use App\Core\Model;

class Product extends Model {
    public function getProducts($tenant_id) {
        $this->db->query('SELECT p.*, c.name as category_name
                          FROM products p
                          LEFT JOIN categories c ON p.category_id = c.id
                          WHERE p.tenant_id = :tenant_id
                          ORDER BY p.created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addProduct($data) {
        $this->db->query('INSERT INTO products (tenant_id, category_id, sku, name, description, price, stock_quantity, min_stock_level, unit)
                          VALUES (:tenant_id, :category_id, :sku, :name, :description, :price, :stock_quantity, :min_stock_level, :unit)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':sku', $data['sku']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':stock_quantity', $data['stock_quantity']);
        $this->db->bind(':min_stock_level', $data['min_stock_level']);
        $this->db->bind(':unit', $data['unit']);

        return $this->db->execute();
    }

    public function getProductById($id) {
        $this->db->query('SELECT * FROM products WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getVariants($product_id) {
        $this->db->query('SELECT * FROM product_variants WHERE product_id = :product_id');
        $this->db->bind(':product_id', $product_id);
        return $this->db->resultSet();
    }

    public function addVariant($data) {
        $this->db->query('INSERT INTO product_variants (product_id, name, value, sku, price_extra, stock_quantity)
                          VALUES (:product_id, :name, :value, :sku, :price_extra, :stock_quantity)');
        $this->db->bind(':product_id', $data['product_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':value', $data['value']);
        $this->db->bind(':sku', $data['sku']);
        $this->db->bind(':price_extra', $data['price_extra']);
        $this->db->bind(':stock_quantity', $data['stock_quantity']);
        return $this->db->execute();
    }

    public function updateProduct($data) {
        $this->db->query('UPDATE products SET category_id = :category_id, sku = :sku, name = :name, description = :description, price = :price, stock_quantity = :stock_quantity, min_stock_level = :min_stock_level, unit = :unit WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':sku', $data['sku']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':stock_quantity', $data['stock_quantity']);
        $this->db->bind(':min_stock_level', $data['min_stock_level']);
        $this->db->bind(':unit', $data['unit']);

        return $this->db->execute();
    }

    public function deleteProduct($id) {
        $this->db->query('DELETE FROM products WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
