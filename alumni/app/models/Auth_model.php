<?php

class Auth_model {
    private $table = 'alumnis';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function checkLogin($nomor_induk, $name) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE nomor_induk = :nomor_induk AND name = :name");
        $this->db->bind('nomor_induk', $nomor_induk);
        $this->db->bind('name', $name);
        $row = $this->db->single();

        if ($row) {
            return $row;
        }
        return false;
    }
}