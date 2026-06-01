<?php

class Report extends Controller {

    private $reportModel;

    public function __construct() {
        Middleware::auth();
        $this->reportModel = $this->model('Report_model');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/forum');
            exit;
        }

        $targetType  = $_POST['target_type']  ?? '';
        $targetId    = (int) ($_POST['target_id']   ?? 0);
        $reason      = $_POST['reason']       ?? '';
        $description = trim($_POST['description'] ?? '') ?: null;
        $redirectTo  = $_POST['redirect_to']  ?? BASEURL . '/forum';

        $validTypes   = ['forum', 'comment'];
        $validReasons = ['spam', 'phishing', 'malware', 'harassment', 'misinformation', 'other'];

        if (!in_array($targetType, $validTypes) || !in_array($reason, $validReasons) || $targetId <= 0) {
            Flasher::setFlash('Data laporan tidak valid.', 'danger');
            header('Location: ' . $redirectTo);
            exit;
        }

        $result = $this->reportModel->store(
            $_SESSION['user_id'],
            $targetType,
            $targetId,
            $reason,
            $description
        );

        if ($result === false) {
            Flasher::setFlash('Kamu sudah pernah melaporkan konten ini.', 'warning');
        } else {
            Flasher::setFlash('Laporan berhasil dikirim. Tim kami akan meninjaunya.', 'success');
        }

        header('Location: ' . $redirectTo);
        exit;
    }
}