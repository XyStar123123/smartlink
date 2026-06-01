<?php

class Middleware {
    public static function auth() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['admin_login'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    public static function guest() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (isset($_SESSION['admin_login'])) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }
}