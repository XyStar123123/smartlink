<?php

class Auth extends Controller {
    public function login() {
        Middleware::guest();
        $data['title'] = 'Login Admin';
        $this->view('layouts/auth/header', $data);
        $this->view('auth/login');
        $this->view('layouts/auth/footer', $data);
    }

    public function process() {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $admin = $this->model('Auth_model')->getAdminByEmail($email);

        if ($admin) {
            if (password_verify($password, $admin['password'])) {
                // Set Session
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['admin_login'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                $this->model('Auth_model')->updateLastLogin($admin['id']);
                
                header('Location: ' . BASEURL . '/home');
                exit;
            } else {
                Flasher::setFlash('Password salah!', 'danger');
                header('Location: ' . BASEURL . '/auth/login');
                exit;
            }
        } else {
            Flasher::setFlash('Email tidak terdaftar!', 'danger');
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        session_destroy();
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }
}