<?php

class Comment extends Controller {

    // Menampilkan semua komentar (Moderasi Admin)
    public function index() {
        $data['title'] = 'Manajemen Komentar';
        $data['comments'] = $this->model('Comment_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('comment/index', $data); // View untuk list semua komentar
        $this->view('layouts/main/footer');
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

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Comment_model')->create($_POST) > 0) {
                Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            } else {
                Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            }
            // Redirect kembali ke halaman detail forum asal
            header('Location: ' . BASEURL . '/forum/show/' . $_POST['forum_id']);
            exit;
        }
    }

    // Method delete (Hanya Admin/Pemilik yang bisa hapus)
    public function delete($id, $forum_id = null) {
        if ($this->model('Comment_model')->delete($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }

        // Jika hapus dari halaman forum/show, balik ke sana. 
        // Jika dari halaman comment/index, balik ke index.
        if ($forum_id) {
            header('Location: ' . BASEURL . '/forum/show/' . $forum_id);
        } else {
            header('Location: ' . BASEURL . '/comment');
        }
        exit;
    }
}