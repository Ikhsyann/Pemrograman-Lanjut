<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/LevelPedas.php';

class LevelPedasController extends Controller {
    private $levelPedas;

    public function __construct() {
        $this->levelPedas = new LevelPedas();
    }

    public function index() {
        $data = $this->levelPedas->getAll();
        $this->render('level_pedas/index', [
            'data' => $data,
            'flash' => $this->getFlash(),
            'currentController' => 'level_pedas'
        ]);
    }

    public function create() {
        $this->render('level_pedas/edit', [
            'data' => null,
            'errors' => $_SESSION['errors'] ?? [],
            'old' => $_SESSION['old'] ?? [],
            'flash' => $this->getFlash(),
            'currentController' => 'level_pedas'
        ]);
        unset($_SESSION['errors'], $_SESSION['old']);
    }

    public function store() {
        $errors = $this->levelPedas->validate($_POST);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('index.php?c=level_pedas&a=create');
            return;
        }

        $result = $this->levelPedas->create($_POST);
        
        if ($result) {
            $this->setFlash('success', 'Data level pedas berhasil ditambahkan!');
        } else {
            $this->setFlash('error', 'Gagal menambahkan data level pedas!');
        }
        
        $this->redirect('index.php?c=level_pedas&a=index');
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $this->setFlash('error', 'ID tidak ditemukan!');
            $this->redirect('index.php?c=level_pedas&a=index');
            return;
        }

        $data = $this->levelPedas->find($id);
        
        if (!$data) {
            $this->setFlash('error', 'Data tidak ditemukan!');
            $this->redirect('index.php?c=level_pedas&a=index');
            return;
        }

        $this->render('level_pedas/edit', [
            'data' => $data,
            'errors' => $_SESSION['errors'] ?? [],
            'old' => $_SESSION['old'] ?? [],
            'flash' => $this->getFlash(),
            'currentController' => 'level_pedas'
        ]);
        unset($_SESSION['errors'], $_SESSION['old']);
    }

    public function update() {
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            $this->setFlash('error', 'ID tidak ditemukan!');
            $this->redirect('index.php?c=level_pedas&a=index');
            return;
        }

        $errors = $this->levelPedas->validate($_POST);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect("index.php?c=level_pedas&a=edit&id=$id");
            return;
        }

        $result = $this->levelPedas->update($id, $_POST);
        
        if ($result) {
            $this->setFlash('success', 'Data level pedas berhasil diupdate!');
        } else {
            $this->setFlash('error', 'Gagal mengupdate data level pedas!');
        }
        
        $this->redirect('index.php?c=level_pedas&a=index');
    }

    public function delete() {
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            $this->setFlash('error', 'ID tidak ditemukan!');
            $this->redirect('index.php?c=level_pedas&a=index');
            return;
        }

        $result = $this->levelPedas->delete($id);
        
        if ($result) {
            $this->setFlash('success', 'Data level pedas berhasil dihapus!');
        } else {
            $this->setFlash('error', 'Gagal menghapus data level pedas!');
        }
        
        $this->redirect('index.php?c=level_pedas&a=index');
    }
}