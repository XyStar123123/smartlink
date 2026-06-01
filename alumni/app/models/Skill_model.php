<?php

class Skill_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getSkillsByAlumni($alumni_id) {
        // Kita join dari alumni_skills ke tabel master skills
        $this->db->query("SELECT skills.name 
                          FROM alumni_skills 
                          JOIN skills ON alumni_skills.skill_id = skills.id 
                          WHERE alumni_skills.alumni_id = :alumni_id");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }

    public function getAllSkills() {
        $this->db->query("SELECT * FROM skills ORDER BY name ASC");
        return $this->db->resultSet();
    }
}