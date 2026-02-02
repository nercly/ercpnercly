<?php
namespace App\Models;

use App\Core\Model;

class Category extends Model {
    public function getCategories($tenant_id) {
        $this->db->query('SELECT * FROM categories WHERE tenant_id = :tenant_id');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addCategory($data) {
        $this->db->query('INSERT INTO categories (tenant_id, name) VALUES (:tenant_id, :name)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':name', $data['name']);
        return $this->db->execute();
    }
}
