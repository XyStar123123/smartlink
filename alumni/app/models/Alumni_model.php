<?php

class Alumni_model {
    private $table = 'alumnis';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // --- READ METHODS ---
    public function getAlumniById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id=:id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getContactsByAlumni($id) {
        $this->db->query("SELECT * FROM contacts WHERE alumni_id = :id");
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    public function getSkillsByAlumni($id) {
        $this->db->query("SELECT s.name, as_rel.skill_id 
                         FROM alumni_skills as_rel 
                         JOIN skills s ON as_rel.skill_id = s.id 
                         WHERE as_rel.alumni_id = :id");
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    public function getExperienceByAlumni($id) {
        $this->db->query("SELECT * FROM experiences WHERE alumni_id = :id ORDER BY start_year DESC");
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    public function getPrestationsByAlumni($id) {
        $this->db->query("SELECT * FROM prestations WHERE alumni_id = :id ORDER BY start_year DESC");
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    public function getEducationByAlumni($id) {
        $this->db->query("SELECT * FROM educations WHERE alumni_id = :id ORDER BY graduate_year DESC");
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    public function addEducation($data) {
        $query = "INSERT INTO educations (alumni_id, instance, degree, graduate_year, graduate_score) 
                VALUES (:alumni_id, :instance, :degree, :graduate_year, :graduate_score)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $_SESSION['user_id']);
        $this->db->bind('instance', $data['instance']);
        $this->db->bind('degree', $data['degree']);
        $this->db->bind('graduate_year', $data['graduate_year']);
        $this->db->bind('graduate_score', $data['graduate_score']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteEducation($id) {
        $this->db->query("DELETE FROM educations WHERE id = :id AND alumni_id = :aid");
        $this->db->bind('id', $id);
        $this->db->bind('aid', $_SESSION['user_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // --- WRITE METHODS ---

    public function updateDataAlumni($data) {
        $query = "UPDATE alumnis SET 
                    name = :name, 
                    job_role = :job_role, 
                    description = :description 
                  WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('job_role', $data['job_role']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('id', $_SESSION['user_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function addAlumniSkill($data) {
        // Cek dulu apakah sudah punya skill tersebut
        $this->db->query("SELECT id FROM alumni_skills WHERE alumni_id = :aid AND skill_id = :sid");
        $this->db->bind('aid', $_SESSION['user_id']);
        $this->db->bind('sid', $data['skill_id']);
        if($this->db->single()) return 0;

        $this->db->query("INSERT INTO alumni_skills (alumni_id, skill_id) VALUES (:aid, :sid)");
        $this->db->bind('aid', $_SESSION['user_id']);
        $this->db->bind('sid', $data['skill_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function addContact($data) {
        $query = "INSERT INTO contacts (alumni_id, name, link, type, icon) 
                  VALUES (:alumni_id, :name, :link, :type, :icon)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $_SESSION['user_id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('link', $data['link']);
        $this->db->bind('type', $data['type']);
        $this->db->bind('icon', $data['icon']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteContact($id) {
        $this->db->query("DELETE FROM contacts WHERE id = :id AND alumni_id = :alumni_id");
        $this->db->bind('id', $id);
        $this->db->bind('alumni_id', $_SESSION['user_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function addExperience($data) {
        $query = "INSERT INTO experiences (alumni_id, role, company, start_year, end_year, description) 
                  VALUES (:alumni_id, :role, :company, :start_year, :end_year, :description)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $_SESSION['user_id']);
        $this->db->bind('role', $data['role']);
        $this->db->bind('company', $data['company']);
        $this->db->bind('start_year', $data['start_year']);
        $this->db->bind('end_year', $data['end_year'] ?: null);
        $this->db->bind('description', $data['description']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function addPrestation($data) {
        $query = "INSERT INTO prestations (alumni_id, name, instance, start_year, description, certificate_img) 
                  VALUES (:alumni_id, :name, :instance, :start_year, :description, :certificate_img)";
        $this->db->query($query);
        $this->db->bind('alumni_id', $_SESSION['user_id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('instance', $data['instance']);
        $this->db->bind('start_year', $data['start_year']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('certificate_img', $data['certificate_img']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteAlumniSkill($skill_id) {
        $this->db->query("DELETE FROM alumni_skills WHERE alumni_id = :aid AND skill_id = :sid");
        $this->db->bind('aid', $_SESSION['user_id']);
        $this->db->bind('sid', $skill_id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteExperience($id) {
        $this->db->query("DELETE FROM experiences WHERE id = :id AND alumni_id = :aid");
        $this->db->bind('id', $id);
        $this->db->bind('aid', $_SESSION['user_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deletePrestation($id) {
        $this->db->query("DELETE FROM prestations WHERE id = :id AND alumni_id = :aid");
        $this->db->bind('id', $id);
        $this->db->bind('aid', $_SESSION['user_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getPrestationById($id) {
        $this->db->query("SELECT * FROM prestations WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getTotalPosts($id) {
        $this->db->query("SELECT COUNT(*) as total FROM forums WHERE alumni_id = :id");
        $this->db->bind('id', $id);
        return $this->db->single()['total'];
    }

    public function getTotalPrestations($id) {
        $this->db->query("SELECT COUNT(*) as total FROM prestations WHERE alumni_id = :id");
        $this->db->bind('id', $id);
        return $this->db->single()['total'];
    }

    public function getAllAlumni() {
        $this->db->query("SELECT alumnis.*, majors.name as major_name 
                        FROM " . $this->table . "
                        JOIN majors ON alumnis.major_id = majors.id");
        return $this->db->resultSet();
    }

    public function searchAlumni($keyword) {
        $this->db->query("SELECT alumnis.*, majors.name as major_name 
                        FROM " . $this->table . "
                        JOIN majors ON alumnis.major_id = majors.id
                        WHERE alumnis.name LIKE :keyword 
                            OR alumnis.job_role LIKE :keyword2
                            OR majors.name LIKE :keyword3");
        $this->db->bind('keyword',  '%' . $keyword . '%');
        $this->db->bind('keyword2', '%' . $keyword . '%');
        $this->db->bind('keyword3', '%' . $keyword . '%');
        return $this->db->resultSet();
    }
}