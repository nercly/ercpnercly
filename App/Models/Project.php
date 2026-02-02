<?php
namespace App\Models;

use App\Core\Model;

class Project extends Model {
    public function getProjects($tenant_id) {
        $this->db->query('SELECT p.*, c.name as customer_name
                          FROM projects p
                          LEFT JOIN customers c ON p.customer_id = c.id
                          WHERE p.tenant_id = :tenant_id
                          ORDER BY p.created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addProject($data) {
        $this->db->query('INSERT INTO projects (tenant_id, customer_id, name, description, start_date, end_date, status)
                          VALUES (:tenant_id, :customer_id, :name, :description, :start_date, :end_date, :status)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':status', $data['status']);

        return $this->db->execute();
    }
}
