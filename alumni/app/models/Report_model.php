<?php

class Report_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function store($reporterId, $targetType, $targetId, $reason, $description = null) {
        $this->db->query("
            SELECT id FROM reports
            WHERE reporter_id = :reporter_id
              AND target_type = :target_type
              AND target_id   = :target_id
            LIMIT 1
        ");
        $this->db->bind(':reporter_id', $reporterId);
        $this->db->bind(':target_type', $targetType);
        $this->db->bind(':target_id',   $targetId);

        if ($this->db->single()) return false;

        $this->db->query("
            INSERT INTO reports (reporter_id, target_type, target_id, reason, description)
            VALUES (:reporter_id, :target_type, :target_id, :reason, :description)
        ");
        $this->db->bind(':reporter_id', $reporterId);
        $this->db->bind(':target_type', $targetType);
        $this->db->bind(':target_id',   $targetId);
        $this->db->bind(':reason',      $reason);
        $this->db->bind(':description', $description);
        $this->db->execute();

        return $this->db->rowCount() > 0;
    }
}