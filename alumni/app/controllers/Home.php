<?php

class Home extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['judul'] = 'Beranda';

        $userId = $_SESSION['user_id'];
        $alumniModel = $this->model('Alumni_model');
        
        $data['user'] = $alumniModel->getAlumniById($userId);
        
        $data['user']['total_prestation'] = $alumniModel->getTotalPrestations($userId);
        $data['user']['total_posts'] = $alumniModel->getTotalPosts($userId);

        $data['forums'] = $this->model('Forum_model')->getAllForums();
        $data['jobs'] = $this->model('JobVacancy_model')->getAllJobs();

        $this->view('layouts/main/header', $data);
        $this->view('home/index', $data);
        $this->view('layouts/main/footer');
    }
}