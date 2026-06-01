<?php

class CommentLike_model {
    private $table = 'comment_likes';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function toggleLike($commentId, $alumniId) {
        // Cek apakah sudah dilike
        $this->db->query("SELECT * FROM " . $this->table . " WHERE comment_id = :c_id AND alumni_id = :a_id");
        $this->db->bind('c_id', $commentId);
        $this->db->bind('a_id', $alumniId);
        
        if($this->db->single()) {
            // Jika ada, hapus (Unlike)
            $this->db->query("DELETE FROM " . $this->table . " WHERE comment_id = :c_id AND alumni_id = :a_id");
        } else {
            // Jika tidak ada, tambah (Like)
            $this->db->query("INSERT INTO " . $this->table . " (comment_id, alumni_id, is_liked) VALUES (:c_id, :a_id, 1)");
        }
        
        $this->db->bind('c_id', $commentId);
        $this->db->bind('a_id', $alumniId);
        return $this->db->execute();
    }

    public function userLiked($commentId, $alumniId) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE comment_id = :c_id AND alumni_id = :a_id");
        $this->db->bind('c_id', $commentId);
        $this->db->bind('a_id', $alumniId);
        return $this->db->single() ? true : false;
    }

    public function getTotalLikes($commentId) {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table . " WHERE comment_id = :c_id");
        $this->db->bind('c_id', $commentId);
        return $this->db->single()['total'];
    }
}