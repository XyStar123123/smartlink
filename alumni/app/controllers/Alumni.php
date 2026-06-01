<?php

class Alumni extends Controller {
    public function index() {
        $data['judul'] = 'Direktori Alumni';
        $data['user'] = $this->model('Alumni_model')->getAlumniById($_SESSION['user_id']);
        $alumniModel = $this->model('Alumni_model');

        // Cek apakah ada keyword pencarian
        if (isset($_POST['keyword']) && !empty($_POST['keyword'])) {
            $allAlumni = $alumniModel->searchAlumni($_POST['keyword']);
        } else {
            $allAlumni = $alumniModel->getAllAlumni();
        }

        foreach ($allAlumni as &$alumni) {
            $alumni['total_posts'] = $alumniModel->getTotalPosts($alumni['id']);
            $alumni['total_prestations'] = $alumniModel->getTotalPrestations($alumni['id']);
        }

        $data['alumni'] = $allAlumni;
        $data['keyword'] = $_POST['keyword'] ?? '';

        $this->view('layouts/main/header', $data);
        $this->view('alumni/index', $data);
        $this->view('layouts/main/footer');
    }

    public function detail($id) {
        $alumniModel = $this->model('Alumni_model');
        $alumni = $alumniModel->getAlumniById($id);

        if (!$alumni) {
            // Redirect jika ID tidak ditemukan
            header('Location: ' . BASEURL . '/alumni');
            exit;
        }

        $data['judul'] = 'Profil ' . $alumni['name'];
        $data['alumni'] = $alumni;
        $data['educations'] = $alumniModel->getEducationByAlumni($id);
        $data['experiences'] = $alumniModel->getExperienceByAlumni($id);
        $data['prestations'] = $alumniModel->getPrestationsByAlumni($id);
        $data['contacts'] = $alumniModel->getContactsByAlumni($id);
        $data['skills'] = $alumniModel->getSkillsByAlumni($id);

        $this->view('layouts/main/header', $data);
        $this->view('alumni/profil', $data);
        $this->view('layouts/main/footer');
    }

    public function deleteSkill($id) {
        if ($this->model('Alumni_model')->deleteAlumniSkill($id) > 0) {
            Flasher::setFlash('berhasil', 'keahlian dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    // HAPUS PENGALAMAN
    public function deleteExperience($id) {
        if ($this->model('Alumni_model')->deleteExperience($id) > 0) {
            Flasher::setFlash('berhasil', 'pengalaman dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    // HAPUS PRESTASI
    public function deletePrestation($id) {
        // Ambil data dulu untuk hapus file gambar
        $prestation = $this->model('Alumni_model')->getPrestationById($id);
        $target_file = __DIR__ . '/../../../public/img/prestations/' . $prestation['certificate_img'];
        if($prestation['certificate_img'] != '') {
            unlink($target_file);
        }

        if ($this->model('Alumni_model')->deletePrestation($id) > 0) {
            Flasher::setFlash('berhasil', 'prestasi dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }
}