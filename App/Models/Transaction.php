<?php
namespace App\Models;

use App\Core\Model;

class Transaction extends Model {
    public function getTransactions($tenant_id) {
        $this->db->query('SELECT * FROM transactions WHERE tenant_id = :tenant_id ORDER BY date DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addTransaction($data) {
        $this->db->query('INSERT INTO transactions (tenant_id, type, category, amount, description, date)
                          VALUES (:tenant_id, :type, :category, :amount, :description, :date)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':date', $data['date']);

        return $this->db->execute();
    }

    public function getSummary($tenant_id) {
        $this->db->query('SELECT
                            SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as total_income,
                            SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as total_expense
                          FROM transactions WHERE tenant_id = :tenant_id');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->single();
    }
}
