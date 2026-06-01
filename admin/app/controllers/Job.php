<?php

class Job extends Controller {
    public function __construct()
    {
        Middleware::auth();
    }

    public function index() {

        $data['title'] = 'Manajemen Peta Kerja';
        $data['job'] = $this->model('Job_model')->getAll();

        if (isset($_POST['keyword']) && $_POST['keyword'] != '') {
            $data['job'] = $this->model('Job_model')->search($_POST['keyword']);
        } else {
            $data['job'] = $this->model('Job_model')->getAll();
        }

        $this->view('layouts/main/header', $data);
        $this->view('job/index', $data);
        $this->view('layouts/main/footer');
    }

    public function create() {
        $data['title'] = 'Tambah Peta Kerja Baru';
        $data['companies'] = $this->model('Company_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('job/create', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if ($this->model('Job_model')->create($_POST) > 0) {
            Flasher::setFlash('Data job berhasil ditambahkan!', 'success');
            header('Location: ' . BASEURL . '/job');
            exit;
        } else {
            Flasher::setFlash('Gagal menambahkan data.', 'danger');
            header('Location: ' . BASEURL . '/job');
            exit;
        }
    }

    public function edit($id) {
        $data['title'] = 'Edit Data Peta Kerja';
        $data['job'] = $this->model('Job_model')->getById($id);
        $data['companies'] = $this->model('Company_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('job/edit', $data);
        $this->view('layouts/main/footer');
    }

    public function update() {
        if ($this->model('Job_model')->update($_POST) > 0) {
            Flasher::setFlash('Data job berhasil diperbarui!', 'success');
            header('Location: ' . BASEURL . '/job');
            exit;
        } else {
            Flasher::setFlash('Tidak ada perubahan data.', 'info');
            header('Location: ' . BASEURL . '/job');
            exit;
        }
    }

    public function delete($id) {
        if ($this->model('Job_model')->delete($id) > 0) {
            Flasher::setFlash('Data job berhasil dihapus!', 'success');
            header('Location: ' . BASEURL . '/job');
            exit;
        } else {
            Flasher::setFlash('Gagal menghapus data.', 'danger');
            header('Location: ' . BASEURL . '/job');
            exit;
        }
    }
}