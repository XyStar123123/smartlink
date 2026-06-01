<?php

class CommentLike_model {
    private $table = 'comment_likes';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT cl.*, a.name as alumni_name FROM comment_likes cl JOIN alumnis a ON cl.alumni_id = a.id");
        return $this->db->resultSet();
    }

    public function create($data) {
        $this->db->query("INSERT INTO comment_likes (alumni_id, comment_id) VALUES (:alumni_id, :comment_id)");
        $this->db->bind('alumni_id', $data['alumni_id']);
        $this->db->bind('comment_id', $data['comment_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM comment_likes WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}