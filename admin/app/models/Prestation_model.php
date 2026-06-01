<?php

class Prestation_model {
    private $table = 'prestations';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Mendapatkan statistik jumlah prestasi per alumni (untuk Index)
    public function getStats() {
        $this->db->query("SELECT a.id, a.name, a.nomor_induk, 
                        (SELECT COUNT(*) FROM $this->table WHERE alumni_id = a.id) as total_prestation 
                        FROM alumnis a ORDER BY a.name ASC");
        return $this->db->resultSet();
    }

    // Mendapatkan semua data prestasi (Global)
    public function getAll() {
        $this->db->query("SELECT p.*, a.name as alumni_name 
                        FROM $this->table p 
                        JOIN alumnis a ON p.alumni_id = a.id 
                        ORDER BY p.start_year DESC");
        return $this->db->resultSet();
    }

    // Mendapatkan prestasi berdasarkan ID Alumni (untuk Show)
    public function getByAlumni($alumni_id) {
        $this->db->query("SELECT * FROM $this->table WHERE alumni_id = :alumni_id ORDER BY start_year DESC");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }

    // Mendapatkan satu data prestasi berdasarkan ID (untuk Edit/Modal)
    public function getById($id) {
        $this->db->query("SELECT * FROM $this->table WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $query = "INSERT INTO $this->table (alumni_id, name, instance, start_year, description, certificate_img) 
                  VALUES (:alumni_id, :name, :instance, :start_year, :description, :certificate_img)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('instance', $data['instance']);
        $this->db->bind('start_year', $data['start_year']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('certificate_img', $data['certificate_img']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE $this->table SET name = :name, instance = :instance, 
                  start_year = :start_year, description = :description, certificate_img = :certificate_img WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('instance', $data['instance']);
        $this->db->bind('start_year', $data['start_year']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('certificate_img', $data['certificate_img']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM $this->table WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}