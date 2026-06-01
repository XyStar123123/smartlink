<?php

class ForumCategory_model {
    private $table = 'forum_categories';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT * FROM $this->table");
        return $this->db->resultSet();
    }
    
    public function getById($id){
        $query = "SELECT * FROM forum_categories WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $query = "INSERT INTO $this->table (name, icon, color) VALUES (:name, :icon, :color)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('icon', $data['icon']);
        $this->db->bind('color', $data['color']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE $this->table SET name = :name, icon = :icon, color = :color WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('icon', $data['icon']);
        $this->db->bind('color', $data['color']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM $this->table WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}