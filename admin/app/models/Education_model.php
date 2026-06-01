<?php

class Education_model {
    private $table = 'educations';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAlumniEducationStats() {
        $query = "SELECT a.id, a.name, a.nomor_induk, 
                         COUNT(e.id) as total_education
                  FROM alumnis a
                  LEFT JOIN educations e ON a.id = e.alumni_id
                  GROUP BY a.id, a.name, a.nomor_induk
                  ORDER BY total_education DESC";
        
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // Di dalam class Education_model
    public function getByAlumniId($alumni_id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE alumni_id = :alumni_id ORDER BY graduate_year DESC");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }

    public function getEducationById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $query = "INSERT INTO educations (alumni_id, degree, instance, graduate_year, graduate_score) 
                  VALUES (:alumni_id, :degree, :instance, :graduate_year, :graduate_score)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('degree', $data['degree']);
        $this->db->bind('instance', $data['instance']);
        $this->db->bind('graduate_year', $data['graduate_year']);
        $this->db->bind('graduate_score', $data['graduate_score']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE educations SET alumni_id = :alumni_id, degree = :degree, instance = :instance, 
                  graduate_year = :graduate_year, graduate_score = :graduate_score WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('degree', $data['degree']);
        $this->db->bind('instance', $data['instance']);
        $this->db->bind('graduate_year', $data['graduate_year']);
        $this->db->bind('graduate_score', $data['graduate_score']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM educations WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}