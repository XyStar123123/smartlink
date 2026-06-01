<?php

class Forum_model {
    private $table = 'forums';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllForums() {
        $this->db->query("SELECT forums.*, alumnis.name as author_name, forum_categories.name as category_name 
                          FROM " . $this->table . "
                          JOIN alumnis ON forums.alumni_id = alumnis.id
                          JOIN forum_categories ON forums.category_id = forum_categories.id
                          ORDER BY forums.created_at DESC");
        return $this->db->resultSet();
    }

    public function getForumById($id) {
        $query = "SELECT forums.*, 
                        alumnis.name as author_name, 
                        forum_categories.name as category_name 
                FROM " . $this->table . "
                JOIN alumnis ON forums.alumni_id = alumnis.id
                JOIN forum_categories ON forums.category_id = forum_categories.id
                WHERE forums.id = :id";
        
        $this->db->query($query);
        $this->db->bind('id', $id);
        
        return $this->db->single();
        }

    public function createForum($data){
        $query = "INSERT INTO " . $this->table . " (alumni_id, category_id, title, content, created_at) VALUES (:alumni_id, :category_id, :title, :content, NOW())";
        $this->db->query($query);
        $this->db->bind('alumni_id', $_SESSION['user_id']);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('content', $data['content']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getForumsByFilter($keyword = null, $category_id = null) {
        $query = "SELECT forums.*, alumnis.name as author_name, forum_categories.name as category_name 
                FROM " . $this->table . "
                JOIN alumnis ON forums.alumni_id = alumnis.id
                JOIN forum_categories ON forums.category_id = forum_categories.id
                WHERE 1=1"; // Trik SQL agar bisa append AND terus-menerus

        if ($keyword) {
            $query .= " AND (forums.title LIKE :keyword OR forums.content LIKE :keyword)";
        }

        if ($category_id) {
            $query .= " AND forums.category_id = :category_id";
        }

        $query .= " ORDER BY forums.created_at DESC";

        $this->db->query($query);

        if ($keyword) $this->db->bind('keyword', "%$keyword%");
        if ($category_id) $this->db->bind('category_id', $category_id);

        return $this->db->resultSet();
        }

    public function deleteForum($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}