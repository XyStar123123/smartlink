<?php

class AlumniSkill_model {
    private $table = 'alumni_skills';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $query = "SELECT ask.*, a.name as alumni_name, s.name as skill_name 
                  FROM alumni_skills ask 
                  JOIN alumnis a ON ask.alumni_id = a.id 
                  JOIN skills s ON ask.skill_id = s.id";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function create($data) {
        $this->db->query("INSERT INTO alumni_skills (alumni_id, skill_id) VALUES (:alumni_id, :skill_id)");
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('skill_id', $data['skill_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($alumni_id, $skill_id) {
        $this->db->query("DELETE FROM alumni_skills WHERE alumni_id = :alumni_id AND skill_id = :skill_id");
        $this->db->bind('alumni_id', $alumni_id);
        $this->db->bind('skill_id', $skill_id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}