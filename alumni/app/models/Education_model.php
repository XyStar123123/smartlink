<?php

class Education_model {
    private $table = 'educations';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getEducationByAlumni($alumni_id) {
        $this->db->query("SELECT * FROM " . $this->table . " 
                          WHERE alumni_id = :alumni_id 
                          ORDER BY graduate_year DESC");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }
}