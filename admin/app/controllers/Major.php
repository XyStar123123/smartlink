<?php

class Major extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['title'] = 'Manajemen Jurusan';
        $data['majors'] = $this->model('Major_model')->getAll();
        $this->view('layouts/main/header', $data);
        $this->view('major/index', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if($this->model('Major_model')->create($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/major');
        exit;
    }

    public function update() {
        if($this->model('Major_model')->update($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/major');
        exit;
    }

    public function delete($id) {
        if($this->model('Major_model')->delete($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/major');
        exit;
    }
}