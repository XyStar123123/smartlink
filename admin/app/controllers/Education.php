<?php

class Education extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['title'] = 'Riwayat Pendidikan';
        // Mengambil statistik pendidikan per alumni
        $data['alumni_stats'] = $this->model('Education_model')->getAlumniEducationStats();

        $this->view('layouts/main/header', $data);
        $this->view('education/index', $data);
        $this->view('layouts/main/footer');
    }

    public function show($alumni_id) {
        // Ambil data dasar alumni untuk header
        $data['alumni'] = $this->model('Alumni_model')->getById($alumni_id);
        
        // Ambil semua riwayat pendidikan alumni tersebut
        $data['educations'] = $this->model('Education_model')->getByAlumniId($alumni_id);
        
        $data['title'] = 'Detail Pendidikan Alumni';
        
        $this->view('layouts/main/header', $data);
        $this->view('education/show', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if($this->model('Education_model')->create($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/education/show/' . $_POST['alumni_id']);
        exit;
    }

    public function update() {
        if($this->model('Education_model')->update($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/education/show/' . $_POST['alumni_id']);
        exit;
    }

    public function delete() {
        if($this->model('Education_model')->delete($_POST['id']) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }
        header('Location: ' . BASEURL . '/education/show/' . $_POST['alumni_id']);
        exit;
    }
}