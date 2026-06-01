<?php

class Auth_model {
    private $table = 'admin';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAdminByEmail($email) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE email = :email");
        $this->db->bind('email', $email);
        return $this->db->single();
    }

    public function updateLastLogin($id) {
        $this->db->query("UPDATE " . $this->table . " SET updated_at = CURRENT_TIMESTAMP WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
    }
}