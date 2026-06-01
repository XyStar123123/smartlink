<?php

class Like_model {
    private $table = 'likes';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function toggleLike($forum_id, $alumni_id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE forum_id = :f_id AND alumni_id = :a_id");
        $this->db->bind('f_id', $forum_id);
        $this->db->bind('a_id', $alumni_id);
        $like = $this->db->single();

        if ($like) {
            $this->db->query("DELETE FROM " . $this->table . " WHERE forum_id = :f_id AND alumni_id = :a_id");
        } else {
            $this->db->query("INSERT INTO " . $this->table . " (forum_id, alumni_id, is_liked) VALUES (:f_id, :a_id, 1)");
        }

        $this->db->bind('f_id', $forum_id);
        $this->db->bind('a_id', $alumni_id);
        $this->db->execute();
        
        return $this->getTotalLikes($forum_id);
    }

    public function getTotalLikes($forum_id) {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table . " WHERE forum_id = :f_id");
        $this->db->bind('f_id', $forum_id);
        return $this->db->single()['total'];
    }

    public function userLiked($forum_id, $alumni_id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE forum_id = :f_id AND alumni_id = :a_id");
        $this->db->bind('f_id', $forum_id);
        $this->db->bind('a_id', $alumni_id);
        return $this->db->single() ? true : false;
    }
}