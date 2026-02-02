<?php
namespace App\Models;

use App\Core\Model;

class Customer extends Model {
    public function getCustomers($tenant_id) {
        $this->db->query('SELECT * FROM customers WHERE tenant_id = :tenant_id ORDER BY created_at DESC');
        $this->db->bind(':tenant_id', $tenant_id);
        return $this->db->resultSet();
    }

    public function addCustomer($data) {
        $this->db->query('INSERT INTO customers (tenant_id, type, name, email, phone, address, tax_office, tax_number, notes) VALUES (:tenant_id, :type, :name, :email, :phone, :address, :tax_office, :tax_number, :notes)');
        $this->db->bind(':tenant_id', $data['tenant_id']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':tax_office', $data['tax_office']);
        $this->db->bind(':tax_number', $data['tax_number']);
        $this->db->bind(':notes', $data['notes']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getCustomerById($id) {
        $this->db->query('SELECT * FROM customers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateCustomer($data) {
        $this->db->query('UPDATE customers SET type = :type, name = :name, email = :email, phone = :phone, address = :address, tax_office = :tax_office, tax_number = :tax_number, notes = :notes WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':tax_office', $data['tax_office']);
        $this->db->bind(':tax_number', $data['tax_number']);
        $this->db->bind(':notes', $data['notes']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deleteCustomer($id) {
        $this->db->query('DELETE FROM customers WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
