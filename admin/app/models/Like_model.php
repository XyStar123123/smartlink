<?php

class Like_model {
    private $table = 'likes';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $query = "SELECT l.*, a.name as alumni_name, f.title as forum_title 
                  FROM likes l 
                  JOIN alumnis a ON l.alumni_id = a.id 
                  JOIN forums f ON l.forum_id = f.id";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function create($data) {
        $this->db->query("INSERT INTO likes (alumni_id, forum_id) VALUES (:alumni_id, :forum_id)");
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('forum_id', $data['forum_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM likes WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getTotalLikes($forum_id) {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table . " WHERE forum_id = :f_id");
        $this->db->bind('f_id', $forum_id);
        return $this->db->single()['total'];
    }
}