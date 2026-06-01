<?php

class JobSkill_model {
    private $table = 'job_skills';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT 
                            js.job_vacancy_id,
                            jv.name as job_name,
                            c.name as company_name,
                            GROUP_CONCAT(s.name SEPARATOR ', ') as skills_list
                          FROM " . $this->table . " js
                          JOIN skills s ON js.skill_id = s.id
                          JOIN job_vacancies jv ON js.job_vacancy_id = jv.id
                          JOIN companies c ON jv.company_id = c.id
                          GROUP BY js.job_vacancy_id");
        return $this->db->resultSet();
    }

    public function getByJobId($job_id) {
        $this->db->query("SELECT js.*, s.name as skill_name 
                          FROM job_skills js
                          JOIN skills s ON js.skill_id = s.id
                          WHERE js.job_vacancy_id = :job_id");
        $this->db->bind('job_id', $job_id);
        return $this->db->resultSet();
    }

    public function create($data) {
        $query = "INSERT INTO job_skills (skill_id, job_vacancy_id) VALUES (:skill_id, :job_vacancy_id)";
        $this->db->query($query);
        $this->db->bind('skill_id', $data['skill_id']);
        $this->db->bind('job_vacancy_id', $data['job_vacancy_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($data) {
        $query = "UPDATE job_skills SET skill_id = :skill_id, job_vacancy_id = :job_vacancy_id WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('skill_id', $data['skill_id']);
        $this->db->bind('job_vacancy_id', $data['job_vacancy_id']);
        $this->db->bind('id', $data['id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}