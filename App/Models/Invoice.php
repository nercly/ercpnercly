<?php
namespace App\Models;

use App\Core\Model;

class Invoice extends Model {
    public function getInvoices($tenant_id) {
        $this->db->query('SELECT i.*, c.name as customer_name
                          FROM invoices i
                          JOIN customers c ON i.customer_id = c.id
                          WHERE i.tenant_id = :tenant_id
                          ORDER BY i.created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addInvoice($data) {
        $this->db->query('INSERT INTO invoices (tenant_id, customer_id, proposal_id, invoice_number, total_amount, status, due_date)
                          VALUES (:tenant_id, :customer_id, :proposal_id, :invoice_number, :total_amount, :status, :due_date)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':proposal_id', $data['proposal_id']);
        $this->db->bind(':invoice_number', $data['invoice_number']);
        $this->db->bind(':total_amount', $data['total_amount']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':due_date', $data['due_date']);

        return $this->db->execute();
    }
}
