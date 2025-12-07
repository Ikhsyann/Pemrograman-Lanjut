<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TempatMakan.php';
require_once __DIR__ . '/../models/Fasilitas.php';

class FasilitasController extends Controller {
	private $tempatMakan;
	private $fasilitas;

	public function __construct() {
		$this->tempatMakan = new TempatMakan();
		$this->fasilitas = new Fasilitas();
	}

	// Tampilkan fasilitas dari tempat makan tertentu
	public function view() {
		$id_tempat = $_GET['id'] ?? null;
        
		if (!$id_tempat) {
			$this->setFlash('error', 'ID tempat makan tidak ditemukan!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		$tempat = $this->tempatMakan->find($id_tempat);
		if (!$tempat) {
			$this->setFlash('error', 'Data tempat makan tidak ditemukan!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		// Ambil fasilitas yang sudah dipilih
		$fasilitasTempat = $this->tempatMakan->getFasilitas($id_tempat);
		
		// Ambil semua fasilitas untuk ditambahkan
		$allFasilitas = $this->fasilitas->getAll();
		
		$this->render('fasilitas/view', [
			'tempat' => $tempat,
			'fasilitasTempat' => $fasilitasTempat,
			'allFasilitas' => $allFasilitas,
			'flash' => $this->getFlash(),
			'currentController' => 'fasilitas'
		]);
	}

	// Tambah fasilitas ke tempat makan
	public function add() {
		$id_tempat = $_POST['id_tempat'] ?? null;
		$id_fasilitas = $_POST['id_fasilitas'] ?? null;
        
		if (!$id_tempat || !$id_fasilitas) {
			$this->setFlash('error', 'Data tidak lengkap!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		$result = $this->tempatMakan->addFasilitas($id_tempat, $id_fasilitas);
        
		if ($result) {
			$this->setFlash('success', 'Fasilitas berhasil ditambahkan!');
		} else {
			$this->setFlash('error', 'Gagal menambahkan fasilitas! (mungkin sudah ada)');
		}
        
		$this->redirect("index.php?c=fasilitas&a=view&id={$id_tempat}");
	}

	// Hapus fasilitas dari tempat makan
	public function remove() {
		$id_tempat = $_POST['id_tempat'] ?? null;
		$id_fasilitas = $_POST['id_fasilitas'] ?? null;
        
		if (!$id_tempat || !$id_fasilitas) {
			$this->setFlash('error', 'Data tidak lengkap!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		$result = $this->tempatMakan->removeFasilitas($id_tempat, $id_fasilitas);
        
		if ($result) {
			$this->setFlash('success', 'Fasilitas berhasil dihapus!');
		} else {
			$this->setFlash('error', 'Gagal menghapus fasilitas!');
		}
        
		$this->redirect("index.php?c=fasilitas&a=view&id={$id_tempat}");
	}
}