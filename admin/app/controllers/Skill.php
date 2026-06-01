<?php

class Skill extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['title'] = 'Master Skill';
        $data['skills'] = $this->model('Skill_model')->getAll();
        $this->view('layouts/main/header', $data);
        $this->view('skill/index', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if($this->model('Skill_model')->create($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/skill');
        exit;
    }

    public function update() {
        if($this->model('Skill_model')->update($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/skill');
        exit;
    }

    public function delete($id) {
        if($this->model('Skill_model')->delete($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/skill');
        exit;
    }
}