<?php

class JobVacancy_model {
    private $table = 'job_vacancies';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllJobs() {
        $this->db->query("SELECT job_vacancies.*, companies.name as company_name 
                          FROM " . $this->table . "
                          JOIN companies ON job_vacancies.company_id = companies.id");
        return $this->db->resultSet();
    }

    public function getJobsByKeyword($keyword) {
        $this->db->query("SELECT job_vacancies.*, companies.name as company_name 
                        FROM " . $this->table . "
                        JOIN companies ON job_vacancies.company_id = companies.id
                        WHERE job_vacancies.name LIKE :keyword 
                        OR companies.name LIKE :keyword 
                        OR job_vacancies.location LIKE :keyword");
        $this->db->bind('keyword', "%$keyword%");
        return $this->db->resultSet();
    }
}