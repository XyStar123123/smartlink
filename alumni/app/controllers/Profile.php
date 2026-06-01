<?php

class Profile extends Controller {

    public function __construct() {
        Middleware::auth();
    }

    public function index() {
        $data['judul'] = 'Profil Saya';
        $alumni_id = $_SESSION['user_id'];

        $data['alumni'] = $this->model('Alumni_model')->getAlumniById($alumni_id);
        $data['prestations'] = $this->model('Alumni_model')->getPrestationsByAlumni($alumni_id);
        $data['experiences'] = $this->model('Alumni_model')->getExperienceByAlumni($alumni_id);
        $data['skills'] = $this->model('Alumni_model')->getSkillsByAlumni($alumni_id);
        $data['contacts'] = $this->model('Alumni_model')->getContactsByAlumni($alumni_id);
        $data['educations'] = $this->model('Alumni_model')->getEducationByAlumni($alumni_id);
        $data['user'] = $this->model('Alumni_model')->getAlumniById($alumni_id);
        
        // Memastikan Skill_model punya getAllSkills()
        $data['all_skills'] = $this->model('Skill_model')->getAllSkills();

        $this->view('layouts/main/header', $data);
        $this->view('profile/index', $data);
        $this->view('layouts/main/footer');
    }

    // UPDATE PROFIL DASAR
    public function update() {
        if ($this->model('Alumni_model')->updateDataAlumni($_POST) > 0) {
            Flasher::setFlash('berhasil', 'profil diperbarui', 'success');
        } else {
            Flasher::setFlash('info', 'tidak ada perubahan data', 'info');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    // TAMBAH SKILL (Insert ke alumni_skills berdasarkan skill_id)
    public function addSkill() {
        if ($this->model('Alumni_model')->addAlumniSkill($_POST) > 0) {
            Flasher::setFlash('berhasil', 'skill ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'skill sudah ada atau gagal', 'danger');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    // TAMBAH KONTAK (Social Media)
    public function addContact() {
        // Logika sederhana penentuan icon Lucide berdasarkan type
        $icons = [
            'LinkedIn' => 'linkedin',
            'Instagram' => 'instagram',
            'WhatsApp' => 'phone',
            'Facebook' => 'facebook',
            'X' => 'twitter',
            'YouTube' => 'youtube'
        ];
        $_POST['icon'] = $icons[$_POST['type']] ?? 'link';

        if ($this->model('Alumni_model')->addContact($_POST) > 0) {
            Flasher::setFlash('berhasil', 'kontak ditambahkan', 'success');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    public function deleteContact($id) {
        if ($this->model('Alumni_model')->deleteContact($id) > 0) {
            Flasher::setFlash('berhasil', 'kontak dihapus', 'success');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    // TAMBAH PENGALAMAN KERJA
    public function addExperience() {
        if ($this->model('Alumni_model')->addExperience($_POST) > 0) {
            Flasher::setFlash('berhasil', 'pengalaman ditambahkan', 'success');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    // TAMBAH PRESTASI (Dengan Upload Gambar)
    public function addPrestation() {
        $imgName = '';
        if($_FILES['certificate_img']['error'] === 0) {
            $imgName = $this->uploadFile($_FILES['certificate_img'], 'prestations');
        }
        
        $_POST['certificate_img'] = $imgName;

        if ($this->model('Alumni_model')->addPrestation($_POST) > 0) {
            Flasher::setFlash('berhasil', 'prestasi ditambahkan', 'success');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    // Helper untuk upload file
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

    // HAPUS SKILL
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

    public function addEducation() {
        if ($this->model('Alumni_model')->addEducation($_POST) > 0) {
            Flasher::setFlash('berhasil', 'pendidikan ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'pendidikan gagal ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    public function deleteEducation($id) {
        if ($this->model('Alumni_model')->deleteEducation($id) > 0) {
            Flasher::setFlash('berhasil', 'pendidikan dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'pendidikan dihapus', 'danger');
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }
}