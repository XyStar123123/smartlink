<?php

class ForumCategory extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['title'] = 'Kategori Forum';
        $data['categories'] = $this->model('ForumCategory_model')->getAll();

        $this->view('layouts/main/header', $data);
        $this->view('forum_category/index', $data);
        $this->view('layouts/main/footer');
    }

    public function create() {
        $data['title'] = 'Tambah Kategori';
        $this->view('layouts/main/header', $data);
        $this->view('forum_category/create', $data); // Tampilkan file form create
        $this->view('layouts/main/footer');
    }

    public function edit($id) {
        $data['title'] = 'Edit Kategori';
        $data['category'] = $this->model('ForumCategory_model')->getById($id);
        $this->view('layouts/main/header', $data);
        $this->view('forum_category/edit', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        if ($this->model('ForumCategory_model')->create($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/forumcategory');
        exit;
    }

    public function update() {
        if ($this->model('ForumCategory_model')->update($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/forumcategory');
        exit;
    }

    public function delete() {
        if (isset($_POST['id'])) {
            if ($this->model('ForumCategory_model')->delete($_POST['id']) > 0) {
                Flasher::setFlash('berhasil', 'dihapus', 'success');
            }
        }
        header('Location: ' . BASEURL . '/forumcategory');
        exit;
    }
}