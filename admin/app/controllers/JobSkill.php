<?php

class JobSkill extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['title'] = 'Skill Perusahaan';
        $data['job_skills'] = $this->model('JobSkill_model')->getAll();
        
        $data['all_skills'] = $this->model('Skill_model')->getAll();
        $data['all_jobs'] = $this->model('Job_model')->getAll();
        
        $this->view('layouts/main/header', $data);
        $this->view('job_skill/index', $data);
        $this->view('layouts/main/footer');
    }

    public function show($job_id) {
        $data['job'] = $this->model('Job_model')->getById($job_id);
        $data['current_skills'] = $this->model('JobSkill_model')->getByJobId($job_id);
        $data['all_skills'] = $this->model('Skill_model')->getAll();
        $data['title'] = 'Kelola Skill: ' . $data['job']['name'];

        $this->view('layouts/main/header', $data);
        $this->view('job_skill/show', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if($this->model('JobSkill_model')->create($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/jobskill');
        exit;
    }

    public function update() {
        if($this->model('JobSkill_model')->update($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/jobskill');
        exit;
    }

    public function delete($id) {
        if($this->model('JobSkill_model')->delete($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/jobskill');
        exit;
    }
}