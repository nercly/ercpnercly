<?php
namespace App\Models;

use App\Core\Model;

class Order extends Model {
    public function getOrders($tenant_id) {
        $this->db->query('SELECT o.*, c.name as customer_name
                          FROM orders o
                          JOIN customers c ON o.customer_id = c.id
                          WHERE o.tenant_id = :tenant_id
                          ORDER BY o.created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function getOrderById($id) {
        $this->db->query('SELECT o.*, c.name as customer_name
                          FROM orders o
                          JOIN customers c ON o.customer_id = c.id
                          WHERE o.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addOrder($data) {
        $this->db->query('INSERT INTO orders (tenant_id, customer_id, order_number, total_amount, status, shipping_method)
                          VALUES (:tenant_id, :customer_id, :order_number, :total_amount, :status, :shipping_method)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':order_number', $data['order_number']);
        $this->db->bind(':total_amount', $data['total_amount']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':shipping_method', $data['shipping_method']);

        return $this->db->execute();
    }

    public function updateStatus($id, $status, $tracking_number = null) {
        $this->db->query('UPDATE orders SET status = :status, tracking_number = :tracking_number WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        $this->db->bind(':tracking_number', $tracking_number);
        return $this->db->execute();
    }
}
