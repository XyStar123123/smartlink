<?php

class Comment_model {
    private $table = 'comments';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Ambil semua komentar untuk dashboard admin
    public function getAll() {
        $query = "SELECT c.*, a.name as author_name, f.title as forum_title 
                  FROM " . $this->table . " c 
                  JOIN alumnis a ON c.alumni_id = a.id 
                  JOIN forums f ON c.forum_id = f.id
                  ORDER BY c.created_at DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // Ambil komentar berdasarkan Forum tertentu (Untuk halaman detail forum)
    public function getByForumId($forum_id) {
        $query = "SELECT c.*, a.name as author_name 
                  FROM " . $this->table . " c 
                  JOIN alumnis a ON c.alumni_id = a.id 
                  WHERE c.forum_id = :forum_id 
                  ORDER BY c.created_at ASC";
        $this->db->query($query);
        $this->db->bind('forum_id', $forum_id);
        return $this->db->resultSet();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (alumni_id, forum_id, comment, is_edited, created_at) 
                  VALUES (:alumni_id, :forum_id, :comment, 0, NOW())";
        $this->db->query($query);
        $this->db->bind('alumni_id', $_SESSION['admin_id']); // Otomatis dari session
        $this->db->bind('forum_id', $data['forum_id']);
        $this->db->bind('comment', $data['comment']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getByForumIdWithLikes($forum_id) {
        $query = "SELECT c.*, a.name as author_name,
                (SELECT COUNT(*) FROM comment_likes cl WHERE cl.comment_id = c.id) as total_likes
                FROM " . $this->table . " c
                JOIN alumnis a ON c.alumni_id = a.id
                WHERE c.forum_id = :forum_id
                ORDER BY c.created_at ASC";
                
        $this->db->query($query);
        $this->db->bind('forum_id', $forum_id);
        return $this->db->resultSet();
    }
}