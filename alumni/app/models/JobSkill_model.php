<?php

class JobSkill_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getSkillsByJob($jobVacancyId) {
        // Menarik nama skill dari tabel skills melalui tabel pivot job_skills
        $this->db->query("SELECT skills.name 
                          FROM job_skills 
                          JOIN skills ON job_skills.skill_id = skills.id 
                          WHERE job_skills.job_vacancy_id = :job_id");
        $this->db->bind('job_id', $jobVacancyId);
        return $this->db->resultSet();
    }
}