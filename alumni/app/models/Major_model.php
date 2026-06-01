<?php

class Major_model {
    private $table = 'majors';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllMajors() {
        $this->db->query("SELECT * FROM " . $this->table);
        return $this->db->resultSet();
    }
}