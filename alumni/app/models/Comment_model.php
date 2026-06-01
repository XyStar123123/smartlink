<?php

class Comment_model {
    private $table = 'comments';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getCommentsByForumId($forum_id) {
        $this->db->query("SELECT comments.*, alumnis.name as author_name 
                          FROM " . $this->table . "
                          JOIN alumnis ON comments.alumni_id = alumnis.id
                          WHERE forum_id = :forum_id
                          ORDER BY created_at ASC");
        $this->db->bind('forum_id', $forum_id);
        return $this->db->resultSet();
    }

    public function tambahKomentar($data) {
        $query = "INSERT INTO " . $this->table . " (forum_id, alumni_id, comment, is_edited) 
                  VALUES (:forum_id, :alumni_id, :comment, 0)";
        $this->db->query($query);
        $this->db->bind('forum_id', $data['forum_id']);
        $this->db->bind('alumni_id', $_SESSION['user_id']);
        $this->db->bind('comment', $data['comment']);
        
        $this->db->execute();
        return $this->db->rowCount(); // Buat ngecek berhasil/nggak
    }

    public function ubahKomentar($data) {
        $query = "UPDATE " . $this->table . " 
                SET comment = :comment, is_edited = 1 
                WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('comment', $data['comment']);
        $this->db->bind('id', $data['comment_id']);
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getCommentById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getTotalCommentById($id){
        $this->db->query("SELECT COUNT(*) as total_comments FROM " . $this->table . " WHERE forum_id = :forum_id");
        $this->db->bind('forum_id', $id);
        return $this->db->single()['total_comments'];
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}