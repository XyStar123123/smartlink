<?php

class Home extends Controller {
    public function index() {
        $data['judul'] = 'SmartLink Ecosystem';
        $data['stats'] = [
            ['label' => 'Forum Diskusi', 'value' => 'Terbuka'],
            ['label' => 'Peta Kerja', 'value' => 'Aktif'],
            ['label' => 'Direktori Alumni', 'value' => 'Terhubung'],
        ];

        $this->view('layouts/main/header', $data);
        $this->view('home/index', $data);
        $this->view('layouts/main/footer', $data);
    }
}
