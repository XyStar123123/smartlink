<?php

class Experience extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    // Menampilkan daftar alumni & jumlah riwayat kerjanya
    public function index() {
        $data['title'] = 'Pengalaman Kerja';
        $data['alumni_stats'] = $this->model('Experience_model')->stats();

        $this->view('layouts/main/header', $data);
        $this->view('experience/index', $data);
        $this->view('layouts/main/footer');
    }

    // Menampilkan detail riwayat kerja per alumni
    public function show($alumni_id) {
        $data['title'] = 'Detail Pengalaman Alumni';
        $data['alumni'] = $this->model('Alumni_model')->getById($alumni_id);
        $data['experiences'] = $this->model('Experience_model')->getByAlumni($alumni_id);

        $this->view('layouts/main/header', $data);
        $this->view('experience/show', $data);
        $this->view('layouts/main/footer');
    }

    // Simpan Data Baru
    public function store() {
        if ($this->model('Experience_model')->create($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/experience/show/' . $_POST['alumni_id']);
        exit;
    }

    // Update Data
    public function update() {
        if ($this->model('Experience_model')->update($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/experience/show/' . $_POST['alumni_id']);
        exit;
    }

    // Hapus Data (POST)
    public function delete() {
        if (isset($_POST['id'])) {
            if ($this->model('Experience_model')->delete($_POST['id']) > 0) {
                Flasher::setFlash('berhasil', 'dihapus', 'success');
            } else {
                Flasher::setFlash('gagal', 'dihapus', 'danger');
            }
        }
        header('Location: ' . BASEURL . '/experience/show/' . $_POST['alumni_id']);
        exit;
    }
}