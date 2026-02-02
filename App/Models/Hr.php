<?php
namespace App\Models;

use App\Core\Model;

class Hr extends Model {
    // Leave Management
    public function getLeaves($tenant_id) {
        $this->db->query('SELECT l.*, u.name as user_name
                          FROM hr_leaves l
                          JOIN users u ON l.user_id = u.id
                          WHERE l.tenant_id = :tenant_id
                          ORDER BY l.created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addLeave($data) {
        $this->db->query('INSERT INTO hr_leaves (tenant_id, user_id, type, start_date, end_date, reason)
                          VALUES (:tenant_id, :user_id, :type, :start_date, :end_date, :reason)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':reason', $data['reason']);

        return $this->db->execute();
    }

    public function updateLeaveStatus($id, $status) {
        $this->db->query('UPDATE hr_leaves SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    // Payroll Management
    public function getPayroll($tenant_id) {
        $this->db->query('SELECT p.*, u.name as user_name
                          FROM hr_payroll p
                          JOIN users u ON p.user_id = u.id
                          WHERE p.tenant_id = :tenant_id
                          ORDER BY p.year DESC, p.month DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addPayroll($data) {
        $this->db->query('INSERT INTO hr_payroll (tenant_id, user_id, month, year, base_salary, bonuses, deductions, net_salary)
                          VALUES (:tenant_id, :user_id, :month, :year, :base_salary, :bonuses, :deductions, :net_salary)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':month', $data['month']);
        $this->db->bind(':year', $data['year']);
        $this->db->bind(':base_salary', $data['base_salary']);
        $this->db->bind(':bonuses', $data['bonuses']);
        $this->db->bind(':deductions', $data['deductions']);
        $this->db->bind(':net_salary', $data['net_salary']);

        return $this->db->execute();
    }
}
