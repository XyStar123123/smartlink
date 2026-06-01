<?php

class Forum extends Controller {
    public function __construct() {
        // Pager keamanan
        Middleware::auth();
    }

    public function index() {
        $data['judul'] = 'Forum Diskusi';
        $data['user'] = $this->model('Alumni_model')->getAlumniById($_SESSION['user_id']);
        
        // Tangkap input pencarian dan kategori
        $keyword = $_POST['keyword'] ?? $_GET['keyword'] ?? null;
        $category_id = $_GET['category'] ?? null;

        $forums = $this->model('Forum_model')->getForumsByFilter($keyword, $category_id);
        $data['categories'] = $this->model('ForumCategory_model')->getAllCategories();
        $likeModel = $this->model('Like_model');

        foreach ($forums as &$f) {
            $f['total_likes'] = $likeModel->getTotalLikes($f['id']);
            $f['user_already_liked'] = $likeModel->userLiked($f['id'], $_SESSION['user_id']);
        }

        $data['forums'] = $forums;
        $data['keyword'] = $keyword;
        $data['current_category'] = $category_id;

        $this->view('layouts/main/header', $data);
        $this->view('forum/index', $data);
        $this->view('layouts/main/footer');
    }

    public function create() {
        $data['judul'] = 'Buat Postingan Baru';
        $data['categories'] = $this->model('ForumCategory_model')->getAllCategories();

        $this->view('layouts/main/header', $data);
        $this->view('forum/create', $data);
        $this->view('layouts/main/footer');
    }

    public function store(){
        if( empty($_POST['title']) || empty($_POST['content']) ) {
            Flasher::setFlash('Judul dan konten tidak boleh kosong!', 'danger');
            header('Location: ' . BASEURL . '/forum/create');
            exit;
        }

        if( $this->model('Forum_model')->createForum($_POST) > 0 ) {
            // Kalau baris di DB bertambah (berhasil)
            Flasher::setFlash('Postingan berhasil diterbitkan!', 'success');
            header('Location: ' . BASEURL . '/forum');
            exit;
        } else {
            // Kalau gagal
            Flasher::setFlash('Gagal mengunggah postingan.', 'danger');
            header('Location: ' . BASEURL . '/forum');
            exit;
        }
    }

    public function like($forum_id) {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }

        $alumni_id = $_SESSION['user_id'];
        
        $this->model('Like_model')->toggleLike($forum_id, $alumni_id);

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function detail($id) {
        $data['judul'] = 'Detail Diskusi';
        
        // Ambil detail forum berdasarkan ID
        $forum = $this->model('Forum_model')->getForumById($id);
        $comments = $this->model('Comment_model')->getCommentsByForumId($id);
        
        if (!$forum) {
            Flasher::setFlash('Diskusi tidak ditemukan!', 'danger');
            header('Location: ' . BASEURL . '/forum');
            exit;
        }

        // Suntik data Like seperti di halaman Index
        $likeModel = $this->model('Like_model');
        $commentLikeModel = $this->model('CommentLike_model');
        $forum['total_likes'] = $likeModel->getTotalLikes($id);
        $forum['user_already_liked'] = $likeModel->userLiked($id, $_SESSION['user_id']);
        $forum['total_comments'] = $this->model('Comment_model')->getTotalCommentById($id);

        foreach ($comments as &$c) {
            $c['is_mine'] = ($c['alumni_id'] == $_SESSION['user_id']);
            $c['total_likes'] = $commentLikeModel->getTotalLikes($c['id']);
            $c['user_already_liked'] = $commentLikeModel->userLiked($c['id'], $_SESSION['user_id']);
        }

        $data['forum'] = $forum;
        $data['comments'] = $comments;
        // Nanti di sini kita bisa suntik $data['comments'] juga

        $this->view('layouts/main/header', $data);
        $this->view('forum/detail', $data);
        $this->view('layouts/main/footer');
    }

    public function storeComment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/forum');
            exit;
        }

        if ($this->model('Comment_model')->tambahKomentar($_POST) > 0) {
            Flasher::setFlash('Komentar berhasil ditambahkan!', 'success');
        } else {
            Flasher::setFlash('Gagal mengirim komentar.', 'danger');
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function updateComment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/forum');
            exit;
        }

        $id = $_POST['comment_id'];
        
        // Keamanan: Cek kepemilikan
        $comment = $this->model('Comment_model')->getCommentById($id);
        if ($comment['alumni_id'] != $_SESSION['user_id']) {
            Flasher::setFlash('Akses ditolak!', 'danger');
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        if ($this->model('Comment_model')->ubahKomentar($_POST) > 0) {
            Flasher::setFlash('Komentar diperbarui.', 'success');
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function likeComment($comment_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/forum');
            exit;
        }
        
        $this->model('CommentLike_model')->toggleLike($comment_id, $_SESSION['user_id']);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function deleteComment($id) {
        // 1. Ambil data komentar untuk cek kepemilikan
        $comment = $this->model('Comment_model')->getCommentById($id);
        
        if (!$comment) {
            Flasher::setFlash('Komentar tidak ditemukan!', 'danger');
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        // 2. Keamanan: Hanya pemilik komentar yang bisa hapus (atau Admin jika di sisi dashboard)
        if ($comment['alumni_id'] != $_SESSION['user_id']) {
            Flasher::setFlash('Akses ditolak! Anda tidak bisa menghapus komentar orang lain.', 'danger');
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        // 3. Eksekusi hapus
        if ($this->model('Comment_model')->delete($id) > 0) {
            Flasher::setFlash('Komentar berhasil dihapus.', 'success');
        } else {
            Flasher::setFlash('Gagal menghapus komentar.', 'danger');
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function delete($id) {
        $forum = $this->model('Forum_model')->getForumById($id);

        if (!$forum) {
            Flasher::setFlash('Forum tidak ditemukan!', 'danger');
            header('Location: ' . BASEURL . '/forum');
            exit;
        }

        // Keamanan: hanya pemilik yang bisa hapus
        if ($forum['alumni_id'] != $_SESSION['user_id']) {
            Flasher::setFlash('Akses ditolak!', 'danger');
            header('Location: ' . BASEURL . '/forum');
            exit;
        }

        if ($this->model('Forum_model')->deleteForum($id) > 0) {
            Flasher::setFlash('Postingan berhasil dihapus.', 'success');
        } else {
            Flasher::setFlash('Gagal menghapus postingan.', 'danger');
        }

        header('Location: ' . BASEURL . '/forum');
        exit;
    }
}