<?php

class Help extends Controller {
    public function index() {
        $data['judul'] = 'Pusat Bantuan';
        $this->view('layouts/docs/header', $data);
        $this->view('help/index'); // Buat filenya di views/help/index.php
        $this->view('layouts/docs/footer');
    }

    public function guidelines() {
        $data['judul'] = 'Panduan Komunitas';
        $this->view('layouts/docs/header', $data);
        $this->view('help/guidelines');
        $this->view('layouts/docs/footer');
    }

    public function privacy() {
        $data['judul'] = 'Kebijakan Privasi';
        $this->view('layouts/docs/header', $data);
        $this->view('help/privacy');
        $this->view('layouts/docs/footer');
    }

    public function account() {
        $data['judul'] = 'Bantuan: Akun & Profil';
        $this->view('layouts/docs/header', $data);
        $this->view('help/account');
        $this->view('layouts/docs/footer');
    }

    public function forum() {
        $data['judul'] = 'Bantuan: Forum & Diskusi';
        $this->view('layouts/docs/header', $data);
        $this->view('help/forum');
        $this->view('layouts/docs/footer');
    }
}