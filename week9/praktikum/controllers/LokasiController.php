<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Lokasi.php';

class LokasiController extends Controller {
    private $lokasi;

    public function __construct() {
        $this->lokasi = new Lokasi();
    }

    public function index() {
        $data = $this->lokasi->getAll();
        $this->render('lokasi/index', [
            'data' => $data,
            'flash' => $this->getFlash(),
            'currentController' => 'lokasi'
        ]);
    }

    public function create() {
        $this->render('lokasi/edit', [
            'data' => null,
            'errors' => $_SESSION['errors'] ?? [],
            'old' => $_SESSION['old'] ?? [],
            'flash' => $this->getFlash(),
            'currentController' => 'lokasi'
        ]);
        unset($_SESSION['errors'], $_SESSION['old']);
    }

    public function store() {
        $errors = $this->lokasi->validate($_POST);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('index.php?c=lokasi&a=create');
            return;
        }

        $result = $this->lokasi->create($_POST);
        
        if ($result) {
            $this->setFlash('success', 'Data lokasi berhasil ditambahkan!');
        } else {
            $this->setFlash('error', 'Gagal menambahkan data lokasi!');
        }
        
        $this->redirect('index.php?c=lokasi&a=index');
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $this->setFlash('error', 'ID tidak ditemukan!');
            $this->redirect('index.php?c=lokasi&a=index');
            return;
        }

        $data = $this->lokasi->find($id);
        
        if (!$data) {
            $this->setFlash('error', 'Data tidak ditemukan!');
            $this->redirect('index.php?c=lokasi&a=index');
            return;
        }

        $this->render('lokasi/edit', [
            'data' => $data,
            'errors' => $_SESSION['errors'] ?? [],
            'old' => $_SESSION['old'] ?? [],
            'flash' => $this->getFlash(),
            'currentController' => 'lokasi'
        ]);
        unset($_SESSION['errors'], $_SESSION['old']);
    }

    public function update() {
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            $this->setFlash('error', 'ID tidak ditemukan!');
            $this->redirect('index.php?c=lokasi&a=index');
            return;
        }

        $errors = $this->lokasi->validate($_POST);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect("index.php?c=lokasi&a=edit&id=$id");
            return;
        }

        $result = $this->lokasi->update($id, $_POST);
        
        if ($result) {
            $this->setFlash('success', 'Data lokasi berhasil diupdate!');
        } else {
            $this->setFlash('error', 'Gagal mengupdate data lokasi!');
        }
        
        $this->redirect('index.php?c=lokasi&a=index');
    }

    public function delete() {
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            $this->setFlash('error', 'ID tidak ditemukan!');
            $this->redirect('index.php?c=lokasi&a=index');
            return;
        }

        $result = $this->lokasi->delete($id);
        
        if ($result) {
            $this->setFlash('success', 'Data lokasi berhasil dihapus!');
        } else {
            $this->setFlash('error', 'Gagal menghapus data lokasi!');
        }
        
        $this->redirect('index.php?c=lokasi&a=index');
    }
}