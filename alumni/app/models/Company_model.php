<?php

class Company_model {
    private $table = 'companies';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllCompanies() {
        $this->db->query("SELECT * FROM " . $this->table);
        return $this->db->resultSet();
    }
}