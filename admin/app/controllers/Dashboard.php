<?php

class Dashboard extends Controller {
    public function index() {
        // Cek login manual jika belum ada middleware
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['admin_login'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }

        $data['title'] = 'Dashboard Overview';
        
        // Mengambil data statistik dari berbagai model
        $data['count']['alumni'] = count($this->model('Alumni_model')->getAll());
        $data['count']['jobs'] = count($this->model('Job_model')->getAll());
        $data['count']['forums'] = count($this->model('Forum_model')->getAll());
        $data['count']['companies'] = count($this->model('Company_model')->getAll());

        $this->view('layouts/main/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('layouts/main/footer');
    }
}