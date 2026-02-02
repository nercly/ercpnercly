<?php
namespace App\Models;

use App\Core\Model;

class Task extends Model {
    public function getTasks($tenant_id) {
        $this->db->query('SELECT t.*, p.name as project_name, u.name as assigned_name
                          FROM tasks t
                          LEFT JOIN projects p ON t.project_id = p.id
                          LEFT JOIN users u ON t.assigned_to = u.id
                          WHERE t.tenant_id = :tenant_id
                          ORDER BY t.due_date ASC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addTask($data) {
        $this->db->query('INSERT INTO tasks (tenant_id, project_id, assigned_to, title, description, priority, status, due_date)
                          VALUES (:tenant_id, :project_id, :assigned_to, :title, :description, :priority, :status, :due_date)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':project_id', $data['project_id']);
        $this->db->bind(':assigned_to', $data['assigned_to']);
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':priority', $data['priority']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':due_date', $data['due_date']);

        return $this->db->execute();
    }
}
