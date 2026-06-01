<?php

class Forum_model {
    private $table = 'forums';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        // Menggunakan tabel alumnis dan field alumni_id
        $query = "SELECT f.*, a.name as author_name, c.name as category_name 
                  FROM " . $this->table . " f 
                  LEFT JOIN alumnis a ON f.alumni_id = a.id 
                  LEFT JOIN forum_categories c ON f.category_id = c.id 
                  ORDER BY f.created_at DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getById($id) {
        $query = "SELECT f.*, a.name as author_name, fc.name as category_name 
                FROM forums f
                JOIN alumnis a ON f.alumni_id = a.id
                JOIN forum_categories fc ON f.category_id = fc.id
                WHERE f.id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->single();
    }
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (alumni_id, category_id, title, content, is_edited, created_at) 
                  VALUES (:alumni_id, :category_id, :title, :content, 0, NOW())";
        $this->db->query($query);
        $this->db->bind('alumni_id', $_SESSION['admin_id']); 
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('content', $data['content']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table . " 
                SET category_id = :category_id, 
                    title = :title, 
                    content = :content, 
                    is_edited = 1, 
                    updated_at = NOW() 
                WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('content', $data['content']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function search($keyword) {
        $query = "SELECT f.*, a.name as author_name, c.name as category_name 
                  FROM " . $this->table . " f 
                  LEFT JOIN alumnis a ON f.alumni_id = a.id 
                  LEFT JOIN forum_categories c ON f.category_id = c.id 
                  WHERE f.title LIKE :keyword OR f.content LIKE :keyword OR a.name LIKE :keyword";
        $this->db->query($query);
        $this->db->bind('keyword', "%$keyword%");
        return $this->db->resultSet();
    }
}