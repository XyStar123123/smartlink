<?php

class Alumni_model {
    private $table = 'alumnis';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT a.*, m.name as major_name FROM " . $this->table . " a LEFT JOIN majors m ON a.major_id = m.id");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $query = "INSERT INTO alumnis (name, nomor_induk, job_role, job_company, location, major_id, graduated_year, description) 
                  VALUES (:name, :nomor_induk, :job_role, :job_company, :location, :major_id, :graduated_year, :description)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('nomor_induk', $data['nomor_induk']);
        $this->db->bind('job_role', $data['job_role']);
        $this->db->bind('job_company', $data['job_company']);
        $this->db->bind('location', $data['location']);
        $this->db->bind('major_id', $data['major_id']);
        $this->db->bind('graduated_year', $data['graduated_year']);
        $this->db->bind('description', $data['description']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE alumnis SET name = :name, nomor_induk = :nomor_induk, job_role = :job_role, job_company = :job_company, 
                  location = :location, major_id = :major_id, graduated_year = :graduated_year, description = :description WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('nomor_induk', $data['nomor_induk']);
        $this->db->bind('job_role', $data['job_role']);
        $this->db->bind('job_company', $data['job_company']);
        $this->db->bind('location', $data['location']);
        $this->db->bind('major_id', $data['major_id']);
        $this->db->bind('graduated_year', $data['graduated_year']);
        $this->db->bind('description', $data['description']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function search($keyword) {
        $query = "SELECT a.*, m.name as major_name 
                FROM " . $this->table . " a 
                LEFT JOIN majors m ON a.major_id = m.id 
                WHERE a.name LIKE :keyword OR a.nomor_induk LIKE :keyword";
        
        $this->db->query($query);
        $this->db->bind('keyword', "%$keyword%");
        return $this->db->resultSet();
    }
}