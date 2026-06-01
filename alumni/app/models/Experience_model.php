<?php

class Experience_model {
    private $table = 'experiences';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getExperienceByAlumni($alumni_id) {
        $this->db->query("SELECT * FROM " . $this->table . " 
                          WHERE alumni_id = :alumni_id 
                          ORDER BY start_year DESC");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }
}