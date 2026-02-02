<?php
namespace App\Models;

use App\Core\Model;

class Visitor extends Model {
    public function getVisitors($tenant_id) {
        $this->db->query('SELECT * FROM visitors WHERE tenant_id = :tenant_id ORDER BY entry_time DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addVisitor($data) {
        $this->db->query('INSERT INTO visitors (tenant_id, name, company, purpose, entry_time)
                          VALUES (:tenant_id, :name, :company, :purpose, :entry_time)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':company', $data['company']);
        $this->db->bind(':purpose', $data['purpose']);
        $this->db->bind(':entry_time', $data['entry_time']);

        return $this->db->execute();
    }

    public function updateExitTime($id, $exit_time) {
        $this->db->query('UPDATE visitors SET exit_time = :exit_time WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':exit_time', $exit_time);
        return $this->db->execute();
    }
}
