<?php

class Auth extends Controller {
    public function index() {
        Middleware::guest();
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }

    public function login() {
        Middleware::guest();
        $data['judul'] = 'Login';
        $this->view('layouts/auth/header', $data);
        $this->view('auth/login');
        $this->view('layouts/auth/footer');
    }

    public function processLogin() {
        $nomor_induk = $_POST['nomor_induk'];
        $name = $_POST['name'];

        $user = $this->model('Auth_model')->checkLogin($nomor_induk, $name);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['login'] = true;
            Flasher::setFlash('Login berhasil!', 'success');
            header('Location: ' . BASEURL . '/home');
            exit;
        } else {
            Flasher::setFlash('Akses ditolak! NIS atau Nama salah.', 'danger');
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        Flasher::setFlash('Sesi berakhir, sampai jumpa lagi!', 'success');
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }
}