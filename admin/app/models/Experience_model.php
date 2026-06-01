<?php

class Experience_model {
    private $table = 'experiences';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Untuk halaman Index Admin (Stats per Alumni)
    public function stats() {
        $query = "SELECT a.id, a.name, a.nomor_induk, COUNT(e.id) as total 
                  FROM alumnis a 
                  LEFT JOIN experiences e ON a.id = e.alumni_id 
                  GROUP BY a.id, a.name, a.nomor_induk 
                  ORDER BY total DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // Ambil semua pengalaman milik satu alumni
    public function getByAlumni($alumni_id) {
        $this->db->query("SELECT * FROM $this->table WHERE alumni_id = :alumni_id ORDER BY start_year DESC");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }

    public function create($data) {
        $query = "INSERT INTO $this->table (alumni_id, role, company, start_year, end_year, description) 
                  VALUES (:alumni_id, :role, :company, :start_year, :end_year, :description)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('role', $data['role']);
        $this->db->bind('company', $data['company']);
        $this->db->bind('start_year', $data['start_year']);
        $this->db->bind('end_year', $data['end_year']);
        $this->db->bind('description', $data['description']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE $this->table SET 
                    role = :role, 
                    company = :company, 
                    start_year = :start_year, 
                    end_year = :end_year, 
                    description = :description 
                  WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('role', $data['role']);
        $this->db->bind('company', $data['company']);
        $this->db->bind('start_year', $data['start_year']);
        $this->db->bind('end_year', $data['end_year']);
        $this->db->bind('description', $data['description']);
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