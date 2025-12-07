<?php

/**
 * TempatMakanFactory - Factory Pattern
 * Week 7 - Generate Data Dummy untuk Tempat Makan Ayam Geprek
 * 
 * Methods:
 * - create() : Buat 1 tempat makan random
 * - createMany($count) : Buat banyak tempat makan sekaligus
 * - createForLokasi($id_lokasi) : Buat tempat makan untuk kecamatan tertentu
 * - createWithFasilitas() : Buat tempat makan lengkap dengan fasilitas
 * - createWithMenu() : Buat tempat makan langsung dengan menu-nya
 */

require_once __DIR__ . '/../../config/database.php';

class TempatMakanFactory {
    private $db;
    private $conn;

    // Data dummy untuk generate random
    private $namaTempat = [
        'Geprek', 'Ayam Geprek', 'Geprek Bensu', 'Geprek Sultan', 'Geprek Pangeran',
        'Geprek Sambal', 'Geprek Original', 'Geprek Istimewa', 'Geprek Mantap',
        'Geprek Pedas', 'Geprek Juara', 'Geprek Nikmat', 'Geprek Enak',
        'Warung Geprek', 'Depot Geprek', 'RM Geprek', 'Rumah Geprek',
        'Geprek Express', 'Geprek Corner', 'Geprek Station', 'Geprek Center',
        'Geprek Nusantara', 'Geprek Indonesia', 'Geprek Balikpapan', 'Geprek Kalimantan'
    ];

    private $suffix = [
        'Balikpapan', 'BPP', 'Borneo', 'Kaltim', 'Express', 'Original',
        'Premium', 'Special', 'Istimewa', 'Mantap', 'Juara', 'Top',
        '88', '99', '168', 'Jaya', 'Abadi', 'Sentosa', 'Raya', 'Mas'
    ];

    private $jalan = [
        'Jl. Jenderal Sudirman', 'Jl. Ahmad Yani', 'Jl. MT Haryono', 
        'Jl. Mulawarman', 'Jl. Soekarno Hatta', 'Jl. Gatot Subroto',
        'Jl. Marsma R Iswahyudi', 'Jl. Antasari', 'Jl. Syarifuddin Yoes',
        'Jl. Pierre Tendean', 'Jl. Letjen Suprapto', 'Jl. Pahlawan',
        'Jl. Veteran', 'Jl. Pramuka', 'Jl. Diponegoro', 'Jl. Hasanuddin',
        'Jl. Basuki Rahmat', 'Jl. Hayam Wuruk', 'Jl. Gajah Mada',
        'Jl. Kartini', 'Jl. Dewi Sartika', 'Jl. Imam Bonjol'
    ];

    // ID Lokasi (6 kecamatan Balikpapan)
    private $lokasiIds = [1, 2, 3, 4, 5, 6];

    // ID Fasilitas
    private $fasilitasIds = [1, 2, 3, 4, 5, 6, 7, 8];

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Generate random nama tempat
     */
    private function generateNama() {
        $nama = $this->namaTempat[array_rand($this->namaTempat)];
        $suffix = $this->suffix[array_rand($this->suffix)];
        return "{$nama} {$suffix}";
    }

    /**
     * Generate random alamat
     */
    private function generateAlamat() {
        $jalan = $this->jalan[array_rand($this->jalan)];
        $nomor = rand(1, 199);
        return "{$jalan} No.{$nomor}";
    }

    /**
     * Generate random telepon Balikpapan (0542)
     */
    private function generateTelepon() {
        $suffix = rand(100000, 999999);
        return "0542{$suffix}";
    }

    /**
     * Generate random jam buka (08:00 - 11:00)
     */
    private function generateJamBuka() {
        $hour = rand(8, 11);
        $minute = ['00', '30'][rand(0, 1)];
        return sprintf("%02d:%s:00", $hour, $minute);
    }

    /**
     * Generate random jam tutup (20:00 - 23:00)
     */
    private function generateJamTutup() {
        $hour = rand(20, 23);
        $minute = ['00', '30'][rand(0, 1)];
        return sprintf("%02d:%s:00", $hour, $minute);
    }

    /**
     * METHOD 1: CREATE
     * Buat 1 tempat makan random
     */
    public function create() {
        $data = [
            'nama_tempat' => $this->generateNama(),
            'alamat' => $this->generateAlamat(),
            'id_lokasi' => $this->lokasiIds[array_rand($this->lokasiIds)],
            'telepon' => $this->generateTelepon(),
            'jam_buka' => $this->generateJamBuka(),
            'jam_tutup' => $this->generateJamTutup()
        ];

        $stmt = $this->conn->prepare(
            "INSERT INTO tempat_makan (nama_tempat, alamat, id_lokasi, telepon, jam_buka, jam_tutup) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssisss",
            $data['nama_tempat'],
            $data['alamat'],
            $data['id_lokasi'],
            $data['telepon'],
            $data['jam_buka'],
            $data['jam_tutup']
        );

        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }

        return false;
    }

    /**
     * METHOD 2: CREATE MANY
     * Buat banyak tempat makan sekaligus
     */
    public function createMany($count = 10) {
        $createdIds = [];

        for ($i = 0; $i < $count; $i++) {
            $id = $this->create();
            if ($id) {
                $createdIds[] = $id;
            }
        }

        return $createdIds;
    }

    /**
     * METHOD 3: CREATE FOR LOKASI
     * Buat tempat makan untuk kecamatan tertentu
     */
    public function createForLokasi($id_lokasi, $count = 5) {
        $createdIds = [];

        for ($i = 0; $i < $count; $i++) {
            $data = [
                'nama_tempat' => $this->generateNama(),
                'alamat' => $this->generateAlamat(),
                'id_lokasi' => $id_lokasi,
                'telepon' => $this->generateTelepon(),
                'jam_buka' => $this->generateJamBuka(),
                'jam_tutup' => $this->generateJamTutup()
            ];

            $stmt = $this->conn->prepare(
                "INSERT INTO tempat_makan (nama_tempat, alamat, id_lokasi, telepon, jam_buka, jam_tutup) 
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssisss",
                $data['nama_tempat'],
                $data['alamat'],
                $data['id_lokasi'],
                $data['telepon'],
                $data['jam_buka'],
                $data['jam_tutup']
            );

            if ($stmt->execute()) {
                $createdIds[] = $this->conn->insert_id;
            }
        }

        return $createdIds;
    }

    /**
     * METHOD 4: CREATE WITH FASILITAS
     * Buat tempat makan lengkap dengan fasilitas random
     */
    public function createWithFasilitas() {
        // Buat tempat makan
        $id_tempat = $this->create();

        if ($id_tempat) {
            // Tambahkan fasilitas random (2-5 fasilitas)
            $countFasilitas = rand(2, 5);
            $selectedFasilitas = array_rand(array_flip($this->fasilitasIds), $countFasilitas);

            if (!is_array($selectedFasilitas)) {
                $selectedFasilitas = [$selectedFasilitas];
            }

            foreach ($selectedFasilitas as $id_fasilitas) {
                $stmt = $this->conn->prepare(
                    "INSERT IGNORE INTO tempat_makan_fasilitas (id_tempat, id_fasilitas) VALUES (?, ?)"
                );
                $stmt->bind_param("ii", $id_tempat, $id_fasilitas);
                $stmt->execute();
            }
        }

        return $id_tempat;
    }

    /**
     * METHOD 5: CREATE WITH MENU
     * Buat tempat makan langsung dengan menu-nya
     */
    public function createWithMenu($menuCount = 3) {
        // Buat tempat makan
        $id_tempat = $this->create();

        if ($id_tempat) {
            // Data menu
            $namaMenu = [
                'Ayam Geprek Original', 'Ayam Geprek Keju', 'Ayam Geprek Mozarella',
                'Ayam Geprek Sambal Matah', 'Ayam Geprek Sambal Ijo', 'Ayam Geprek Sambal Bawang',
                'Ayam Geprek Pedas Nusantara', 'Ayam Geprek Jumbo', 'Ayam Geprek Crispy',
                'Ayam Geprek Sambal Merah', 'Ayam Geprek Sambal Hijau', 'Ayam Geprek Extra Pedas'
            ];

            $levelPedasIds = [1, 2, 3, 4, 5];

            for ($i = 0; $i < $menuCount; $i++) {
                $menu = $namaMenu[array_rand($namaMenu)];
                $harga = rand(15, 45) * 1000; // 15rb - 45rb
                $level_pedas = $levelPedasIds[array_rand($levelPedasIds)];
                $deskripsi = "Menu {$menu} dengan harga terjangkau dan rasa yang mantap!";

                $stmt = $this->conn->prepare(
                    "INSERT INTO menu (id_tempat, nama_menu, harga, id_level_pedas, deskripsi) 
                     VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->bind_param("isiis", $id_tempat, $menu, $harga, $level_pedas, $deskripsi);
                $stmt->execute();
            }
        }

        return $id_tempat;
    }

    /**
     * Get total tempat makan di database
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM tempat_makan WHERE deleted_at IS NULL");
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }

    /**
     * Hapus semua data tempat makan (untuk reset saat testing)
     * DANGER: Hanya untuk development/testing!
     */
    public function truncate() {
        $this->conn->query("SET FOREIGN_KEY_CHECKS = 0");
        $this->conn->query("TRUNCATE TABLE tempat_makan_fasilitas");
        $this->conn->query("TRUNCATE TABLE menu");
        $this->conn->query("TRUNCATE TABLE rating");
        $this->conn->query("TRUNCATE TABLE tempat_makan");
        $this->conn->query("SET FOREIGN_KEY_CHECKS = 1");
        return true;
    }
}


