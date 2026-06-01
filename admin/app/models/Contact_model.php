<?php

class Contact_model {
    private $table = 'contacts';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT c.*, a.name as alumni_name FROM contacts c JOIN alumnis a ON c.alumni_id = a.id");
        return $this->db->resultSet();
    }

    public function create($data) {
        $query = "INSERT INTO contacts (alumni_id, type, value) VALUES (:alumni_id, :type, :value)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('type', $data['type']);
        $this->db->bind('value', $data['value']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE contacts SET type = :type, value = :value WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('type', $data['type']);
        $this->db->bind('value', $data['value']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM contacts WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}