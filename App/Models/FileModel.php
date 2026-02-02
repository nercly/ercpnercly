<?php
namespace App\Models;

use App\Core\Model;

class FileModel extends Model {
    public function getFiles($tenant_id) {
        $this->db->query('SELECT f.*, u.name as user_name
                          FROM files f
                          JOIN users u ON f.user_id = u.id
                          WHERE f.tenant_id = :tenant_id
                          ORDER BY f.created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addFile($data) {
        $this->db->query('INSERT INTO files (tenant_id, user_id, related_type, related_id, file_name, file_path, file_type, file_size)
                          VALUES (:tenant_id, :user_id, :related_type, :related_id, :file_name, :file_path, :file_type, :file_size)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':related_type', $data['related_type']);
        $this->db->bind(':related_id', $data['related_id']);
        $this->db->bind(':file_name', $data['file_name']);
        $this->db->bind(':file_path', $data['file_path']);
        $this->db->bind(':file_type', $data['file_type']);
        $this->db->bind(':file_size', $data['file_size']);

        return $this->db->execute();
    }
}
