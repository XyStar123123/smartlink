<?php

class Prestation_model {
    private $table = 'prestations';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPrestationByAlumni($alumni_id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE alumni_id = :alumni_id");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }
}