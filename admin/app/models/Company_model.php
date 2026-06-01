<?php

class Company_model {
    private $table = 'companies';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT * FROM " . $this->table);
        return $this->db->resultSet();
    }

    public function create($data) {
        $this->db->query("INSERT INTO companies (name) VALUES (:name)");
        $this->db->bind('name', $data['name']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $this->db->query("UPDATE companies SET name = :name WHERE id = :id");
        $this->db->bind('id', $data['id']);
        $this->db->bind('name', $data['name']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM companies WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}