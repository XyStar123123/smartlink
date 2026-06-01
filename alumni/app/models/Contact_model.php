<?php

class Contact_model {
    private $table = 'contacts';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getContactsByAlumni($alumni_id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE alumni_id = :alumni_id");
        $this->db->bind('alumni_id', $alumni_id);
        return $this->db->resultSet();
    }
}