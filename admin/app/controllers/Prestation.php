<?php

class Prestation extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['title'] = 'Manajemen Prestasi';
        $data['alumni_stats'] = $this->model('Prestation_model')->getStats();
        $this->view('layouts/main/header', $data);
        $this->view('prestation/index', $data);
        $this->view('layouts/main/footer');
    }

    public function show($alumni_id) {
        $data['alumni'] = $this->model('Alumni_model')->getById($alumni_id);
        $data['prestations'] = $this->model('Prestation_model')->getByAlumni($alumni_id);
        $data['title'] = 'Detail Prestasi Alumni';
        
        $this->view('layouts/main/header', $data);
        $this->view('prestation/show', $data);
        $this->view('layouts/main/footer');
    }

    public function store() {
        $imgName = '';
        if($_FILES['certificate_img']['error'] === 0) {
            $imgName = $this->uploadFile($_FILES['certificate_img'], 'prestations');
        }
        $_POST['certificate_img'] = $imgName;

        if($this->model('Prestation_model')->create($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/prestation/show/' . $_POST['alumni_id']);
        exit;
    }

    public function update() {
        $old_data = $this->model('Prestation_model')->getById($_POST['id']);
        
        if($_FILES['certificate_img']['error'] === 4) {
            $_POST['certificate_img'] = $old_data['certificate_img'];
        } else {
            $imgName = '';
            if($_FILES['certificate_img']['error'] === 0) {
                $imgName = $this->uploadFile($_FILES['certificate_img'], 'prestations');
            }
            $_POST['certificate_img'] = $imgName;
            $oldPath = __DIR__ . '/../../../public/img/prestations/' . $old_data['certificate_img'];
            if(file_exists($oldPath)){
                unlink($oldPath);
            }
        }

        if($this->model('Prestation_model')->update($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/prestation/show/' . $_POST['alumni_id']);
        exit;
    }

    private function uploadFile($file, $folder) {
        $namaFile = $file['name'];
        $tmpName = $file['tmp_name'];
        $ekstensi = explode('.', $namaFile);
        $ekstensi = strtolower(end($ekstensi));
        $namaFileBaru = uniqid() . '.' . $ekstensi;
        
        $destination = __DIR__ . '/../../../public/img/' . $folder . '/';
        if (!is_dir($destination)) {
            mkdir($destination, 0775, true);
        }
        
        if (move_uploaded_file($tmpName, $destination . $namaFileBaru)) {
            return $namaFileBaru;
        }
        return $namaFileBaru;
    }

    public function delete() {
        $data = $this->model('Prestation_model')->getById($_POST['id']);
        if($data['certificate_img'] != 'default.jpg') {
            $filePath = __DIR__ . '/../../../public/img/prestations/' . $data['certificate_img'];
            if(file_exists($filePath)){
                unlink($filePath);
            }
        }

        if($this->model('Prestation_model')->delete($_POST['id']) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/prestation/show/' . $_POST['alumni_id']);
        exit;
    }
}