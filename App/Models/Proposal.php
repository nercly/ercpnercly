<?php
namespace App\Models;

use App\Core\Model;

class Proposal extends Model {
    public function getProposals($tenant_id) {
        $this->db->query('SELECT p.*, c.name as customer_name
                          FROM proposals p
                          JOIN customers c ON p.customer_id = c.id
                          WHERE p.tenant_id = :tenant_id
                          ORDER BY p.created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addProposal($data) {
        $this->db->query('INSERT INTO proposals (tenant_id, customer_id, total_amount, status, valid_until)
                          VALUES (:tenant_id, :customer_id, :total_amount, :status, :valid_until)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':total_amount', $data['total_amount']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':valid_until', $data['valid_until']);

        return $this->db->execute();
    }

    public function updateStatus($id, $status) {
        $this->db->query('UPDATE proposals SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }
}
