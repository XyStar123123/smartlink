<?php

class Job extends Controller {

    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['judul'] = 'Peta Kerja';
        $data['user'] = $this->model('Alumni_model')->getAlumniById($_SESSION['user_id']);
        
        // Ambil keyword jika ada
        $keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';
        
        if (!empty($keyword)) {
            $jobs = $this->model('JobVacancy_model')->getJobsByKeyword($keyword);
        } else {
            $jobs = $this->model('JobVacancy_model')->getAllJobs();
        }
        
        // Loop untuk menyuntikkan skill ke masing-masing job
        foreach ($jobs as &$job) {
            $job['skills'] = $this->model('JobSkill_model')->getSkillsByJob($job['id']);
        }
        
        $data['jobs'] = $jobs;
        $data['keyword'] = $keyword; // Kirim balik ke view untuk isi input value
        
        $this->view('layouts/main/header', $data);
        $this->view('job/index', $data);
        $this->view('layouts/main/footer');
    }
}