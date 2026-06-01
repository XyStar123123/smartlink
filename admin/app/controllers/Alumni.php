<?php

class Alumni extends Controller {
    public function __construct()
    {
        Middleware::auth();
    }

    public function index() {

        $data['title'] = 'Manajemen Alumni';
        $data['alumni'] = $this->model('Alumni_model')->getAll();

        if (isset($_POST['keyword']) && $_POST['keyword'] != '') {
            $data['alumni'] = $this->model('Alumni_model')->search($_POST['keyword']);
        } else {
            $data['alumni'] = $this->model('Alumni_model')->getAll();
        }

        $this->view('layouts/main/header', $data);
        $this->view('alumni/index', $data);
        $this->view('layouts/main/footer');
    }

    public function create() {
        $data['title'] = 'Tambah Alumni Baru';
        $data['majors'] = $this->model('Major_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('alumni/create', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if ($this->model('Alumni_model')->create($_POST) > 0) {
            Flasher::setFlash('Data alumni berhasil ditambahkan!', 'success');
            header('Location: ' . BASEURL . '/alumni');
            exit;
        } else {
            Flasher::setFlash('Gagal menambahkan data.', 'danger');
            header('Location: ' . BASEURL . '/alumni');
            exit;
        }
    }

    public function edit($id) {
        $data['title'] = 'Edit Data Alumni';
        $data['alumni'] = $this->model('Alumni_model')->getById($id);
        $data['majors'] = $this->model('Major_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('alumni/edit', $data);
        $this->view('layouts/main/footer');
    }

    public function update() {
        if ($this->model('Alumni_model')->update($_POST) > 0) {
            Flasher::setFlash('Data alumni berhasil diperbarui!', 'success');
            header('Location: ' . BASEURL . '/alumni');
            exit;
        } else {
            Flasher::setFlash('Tidak ada perubahan data.', 'info');
            header('Location: ' . BASEURL . '/alumni');
            exit;
        }
    }

    public function delete($id) {
        if ($this->model('Alumni_model')->delete($id) > 0) {
            Flasher::setFlash('Data alumni berhasil dihapus!', 'success');
            header('Location: ' . BASEURL . '/alumni');
            exit;
        } else {
            Flasher::setFlash('Gagal menghapus data.', 'danger');
            header('Location: ' . BASEURL . '/alumni');
            exit;
        }
    }
}