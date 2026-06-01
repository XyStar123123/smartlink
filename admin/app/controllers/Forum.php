<?php

class Forum extends Controller {
    public function __construct()
    {
        Middleware::auth();
    }

    public function index() {
        $data['title'] = 'Manajemen Forum Diskusi';
        
        if (isset($_POST['keyword']) && $_POST['keyword'] != '') {
            $data['forum'] = $this->model('Forum_model')->search($_POST['keyword']);
        } else {
            $data['forum'] = $this->model('Forum_model')->getAll();
        }

        $this->view('layouts/main/header', $data);
        $this->view('forum/index', $data);
        $this->view('layouts/main/footer');
    }

    public function create() {
        $data['title'] = 'Buat Diskusi Baru';
        $data['categories'] = $this->model('Category_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('forum/create', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if ($this->model('Forum_model')->create($_POST) > 0) {
            Flasher::setFlash('Diskusi berhasil dipublikasikan!', 'success');
            header('Location: ' . BASEURL . '/forum');
            exit;
        } else {
            Flasher::setFlash('Gagal membuat diskusi.', 'danger');
            header('Location: ' . BASEURL . '/forum');
            exit;
        }
    }

    public function show($id) {
        $data['title'] = 'Detail Moderasi Diskusi';
        
        // Panggil dari Forum_model
        $data['forum'] = $this->model('Forum_model')->getById($id);
        
        // Panggil dari Comment_model
        $data['comments'] = $this->model('Comment_model')->getByForumIdWithLikes($id);

        // Ambil total likes forum untuk ringkasan (dari Like_model jika ada, atau tambahkan di Forum_model)
        $data['forum']['total_likes'] = $this->model('Like_model')->getTotalLikes($id);

        $this->view('layouts/main/header', $data);
        $this->view('forum/show', $data);
        $this->view('layouts/main/footer');
    }

    public function edit($id) {
        $data['title'] = 'Edit Diskusi';
        $data['forum'] = $this->model('Forum_model')->getById($id);
        $data['categories'] = $this->model('Category_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('forum/edit', $data);
        $this->view('layouts/main/footer');
    }

    public function update() {
        if ($this->model('Forum_model')->update($_POST) > 0) {
            Flasher::setFlash('Diskusi berhasil diperbarui!', 'success');
            header('Location: ' . BASEURL . '/forum');
            exit;
        } else {
            Flasher::setFlash('Tidak ada perubahan pada diskusi.', 'info');
            header('Location: ' . BASEURL . '/forum');
            exit;
        }
    }

    public function delete($id) {
        if ($this->model('Forum_model')->delete($id) > 0) {
            Flasher::setFlash('Diskusi berhasil dihapus!', 'success');
            header('Location: ' . BASEURL . '/forum');
            exit;
        } else {
            Flasher::setFlash('Gagal menghapus diskusi.', 'danger');
            header('Location: ' . BASEURL . '/forum');
            exit;
        }
    }
}