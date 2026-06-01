<?php

class Job_model {
    private $table = 'job_vacancies';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT j.*, c.name as company_name FROM " . $this->table .  " j JOIN companies c ON j.company_id = c.id");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table .  " (company_id, name, salary_start_range, salary_end_range, location, description, main_contact, type) 
                  VALUES (:company_id, :name, :salary_start, :salary_end, :location, :description, :main_contact, :type)";
        $this->db->query($query);
        $this->db->bind('company_id', $data['company_id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('salary_start', $data['salary_start_range']);
        $this->db->bind('salary_end', $data['salary_end_range']);
        $this->db->bind('location', $data['location']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('main_contact', $data['main_contact']);
        $this->db->bind('type', $data['type']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table .  " SET company_id = :company_id, name = :name, salary_start_range = :salary_start, 
                  salary_end_range = :salary_end, location = :location, description = :description, main_contact = :main_contact, type = :type WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('company_id', $data['company_id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('salary_start', $data['salary_start_range']);
        $this->db->bind('salary_end', $data['salary_end_range']);
        $this->db->bind('location', $data['location']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('main_contact', $data['main_contact']);
        $this->db->bind('type', $data['type']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table .  " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function search($keyword) {
        $query = "SELECT j.*, c.name as company_name 
                FROM " . $this->table . " j 
                JOIN companies c ON j.company_id = c.id 
                WHERE j.name LIKE :keyword OR c.name LIKE :keyword OR j.location LIKE :keyword";
        $this->db->query($query);
        $this->db->bind('keyword', "%$keyword%");
        return $this->db->resultSet();
    }
}