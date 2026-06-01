<?php

class Report_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll($status = null) {
        $sql = "
            SELECT
                r.*,
                reporter.name           AS reporter_name,
                CASE
                    WHEN r.target_type = 'forum'
                        THEN f.title
                    WHEN r.target_type = 'comment'
                        THEN c.comment
                END                     AS target_content,
                CASE
                    WHEN r.target_type = 'forum'
                        THEN owner_forum.name
                    WHEN r.target_type = 'comment'
                        THEN owner_comment.name
                END                     AS target_owner_name,
                CASE
                    WHEN r.target_type = 'forum'
                        THEN f.id
                    WHEN r.target_type = 'comment'
                        THEN parent_forum.id
                END                     AS forum_id
            FROM reports r
            JOIN alumnis reporter              ON reporter.id = r.reporter_id
            LEFT JOIN forums f                 ON r.target_type = 'forum'   AND f.id = r.target_id
            LEFT JOIN alumnis owner_forum      ON owner_forum.id = f.alumni_id
            LEFT JOIN comments c               ON r.target_type = 'comment' AND c.id = r.target_id
            LEFT JOIN forums parent_forum      ON parent_forum.id = c.forum_id
            LEFT JOIN alumnis owner_comment    ON owner_comment.id = c.alumni_id
        ";

        if ($status) {
            $sql .= " WHERE r.status = :status";
        }

        $sql .= " ORDER BY r.created_at DESC";

        $this->db->query($sql);
        if ($status) $this->db->bind(':status', $status);
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM reports WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function countByStatus() {
        $this->db->query("
            SELECT status, COUNT(*) AS total
            FROM reports
            GROUP BY status
        ");
        $rows = $this->db->resultSet();

        $result = ['pending' => 0, 'resolved' => 0, 'dismissed' => 0];
        foreach ($rows as $row) {
            $result[$row['status']] = (int) $row['total'];
        }
        return $result;
    }

    public function updateStatus($id, $status) {
        $this->db->query("UPDATE reports SET status = :status WHERE id = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':id',     $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM reports WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}