<?php

class Report extends Controller {

    private $reportModel;

    public function __construct() {
        Middleware::auth();
        $this->reportModel = $this->model('Report_model');
    }

    public function index() {
        $status = $_GET['status'] ?? null;

        $data['title']   = 'Manajemen Laporan';
        $data['reports'] = $this->reportModel->getAll($status);
        $data['counts']  = $this->reportModel->countByStatus();
        $data['filter']  = $status;

        $this->view('layouts/main/header', $data);
        $this->view('report/index', $data);
        $this->view('layouts/main/footer');
    }

    public function resolve($id) {
        if ($this->reportModel->updateStatus($id, 'resolved') > 0) {
            Flasher::setFlash('Laporan ditandai sebagai resolved.', 'success');
        } else {
            Flasher::setFlash('Laporan tidak ditemukan.', 'danger');
        }
        header('Location: ' . BASEURL . '/report');
        exit;
    }

    public function dismiss($id) {
        if ($this->reportModel->updateStatus($id, 'dismissed') > 0) {
            Flasher::setFlash('Laporan di-dismiss.', 'info');
        } else {
            Flasher::setFlash('Laporan tidak ditemukan.', 'danger');
        }
        header('Location: ' . BASEURL . '/report');
        exit;
    }

    public function delete($id) {
        if ($this->reportModel->delete($id) > 0) {
            Flasher::setFlash('Laporan berhasil dihapus.', 'success');
        } else {
            Flasher::setFlash('Gagal menghapus laporan.', 'danger');
        }
        header('Location: ' . BASEURL . '/report');
        exit;
    }
}