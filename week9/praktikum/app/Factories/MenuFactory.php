<?php

/**
 * MenuFactory - Factory Pattern
 * Week 7 - Generate Data Dummy untuk Menu Ayam Geprek
 * 
 * Methods:
 * - create() : Buat 1 menu random
 * - createMany($count) : Buat banyak menu sekaligus
 * - createBySpecialization($id_level_pedas) : Menu berdasarkan level pedas
 * - createWithHargaRange($min, $max) : Menu dengan range harga tertentu
 */

require_once __DIR__ . '/../../config/database.php';

class MenuFactory {
    private $db;
    private $conn;

    // Data dummy menu
    private $namaMenu = [
        'Ayam Geprek Original', 'Ayam Geprek Keju', 'Ayam Geprek Mozarella',
        'Ayam Geprek Sambal Matah', 'Ayam Geprek Sambal Ijo', 'Ayam Geprek Sambal Bawang',
        'Ayam Geprek Pedas Nusantara', 'Ayam Geprek Jumbo', 'Ayam Geprek Crispy',
        'Ayam Geprek Sambal Merah', 'Ayam Geprek Sambal Hijau', 'Ayam Geprek Extra Pedas',
        'Ayam Geprek Kemangi', 'Ayam Geprek Terasi', 'Ayam Geprek Petai',
        'Ayam Geprek Seafood', 'Ayam Geprek Blackpepper', 'Ayam Geprek Thai',
        'Ayam Geprek Korean', 'Ayam Geprek BBQ', 'Ayam Geprek Rendang',
        'Ayam Geprek Balado', 'Ayam Geprek Rica-Rica', 'Ayam Geprek Taliwang'
    ];

    private $deskripsi = [
        'Menu favorit dengan rasa yang mantap dan harga terjangkau!',
        'Pilihan terbaik untuk pecinta ayam geprek sejati!',
        'Rasa pedas yang menggugah selera dengan ayam yang renyah!',
        'Menu spesial dengan bumbu rahasia yang bikin ketagihan!',
        'Porsi jumbo dengan harga bersahabat di kantong!',
        'Kombinasi sempurna antara pedas dan gurih!',
        'Menu andalan yang selalu laris setiap hari!',
        'Sensasi pedas yang pas di lidah!',
        'Ayam crispy dengan sambal yang fresh dan mantap!',
        'Menu istimewa yang wajib dicoba!',
        'Rasanya bikin nagih dan pengen lagi!',
        'Menu terlaris dengan rating tinggi!',
        'Cocok untuk makan siang atau malam!',
        'Disajikan dengan nasi hangat dan lalapan segar!',
        'Menu premium dengan kualitas terjamin!'
    ];

    // ID Level Pedas (1-5)
    private $levelPedasIds = [1, 2, 3, 4, 5];

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Get semua ID tempat makan yang aktif
     */
    private function getActiveTempatMakanIds() {
        $result = $this->conn->query("SELECT id FROM tempat_makan WHERE deleted_at IS NULL");
        $ids = [];
        while ($row = $result->fetch_assoc()) {
            $ids[] = $row['id'];
        }
        return $ids;
    }

    /**
     * Generate random harga (15rb - 50rb)
     */
    private function generateHarga($min = 15000, $max = 50000) {
        // Generate kelipatan 1000
        $min = ceil($min / 1000);
        $max = floor($max / 1000);
        return rand($min, $max) * 1000;
    }

    /**
     * METHOD 1: CREATE
     * Buat 1 menu random
     */
    public function create($id_tempat = null) {
        // Jika id_tempat tidak disediakan, ambil random
        if ($id_tempat === null) {
            $tempatIds = $this->getActiveTempatMakanIds();
            if (empty($tempatIds)) {
                return false; // Tidak ada tempat makan
            }
            $id_tempat = $tempatIds[array_rand($tempatIds)];
        }

        $data = [
            'id_tempat' => $id_tempat,
            'nama_menu' => $this->namaMenu[array_rand($this->namaMenu)],
            'harga' => $this->generateHarga(),
            'id_level_pedas' => $this->levelPedasIds[array_rand($this->levelPedasIds)],
            'deskripsi' => $this->deskripsi[array_rand($this->deskripsi)]
        ];

        $stmt = $this->conn->prepare(
            "INSERT INTO menu (id_tempat, nama_menu, harga, id_level_pedas, deskripsi) 
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isiis",
            $data['id_tempat'],
            $data['nama_menu'],
            $data['harga'],
            $data['id_level_pedas'],
            $data['deskripsi']
        );

        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }

        return false;
    }

    /**
     * METHOD 2: CREATE MANY
     * Buat banyak menu sekaligus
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
     * METHOD 3: CREATE BY SPECIALIZATION (Level Pedas)
     * Menu berdasarkan level pedas tertentu
     */
    public function createBySpecialization($id_level_pedas, $count = 5) {
        $createdIds = [];
        $tempatIds = $this->getActiveTempatMakanIds();

        if (empty($tempatIds)) {
            return []; // Tidak ada tempat makan
        }

        for ($i = 0; $i < $count; $i++) {
            $id_tempat = $tempatIds[array_rand($tempatIds)];

            // Sesuaikan nama menu dengan level pedas
            $menuByLevel = [
                1 => ['Ayam Geprek Original', 'Ayam Geprek Keju', 'Ayam Geprek Mozarella', 'Ayam Geprek BBQ'],
                2 => ['Ayam Geprek Sambal Matah', 'Ayam Geprek Balado', 'Ayam Geprek Kemangi'],
                3 => ['Ayam Geprek Sambal Ijo', 'Ayam Geprek Sambal Merah', 'Ayam Geprek Terasi'],
                4 => ['Ayam Geprek Pedas Nusantara', 'Ayam Geprek Rica-Rica', 'Ayam Geprek Taliwang'],
                5 => ['Ayam Geprek Extra Pedas', 'Ayam Geprek Sambal Bawang', 'Ayam Geprek Thai']
            ];

            $menuList = $menuByLevel[$id_level_pedas] ?? $this->namaMenu;
            $nama_menu = $menuList[array_rand($menuList)];

            $data = [
                'id_tempat' => $id_tempat,
                'nama_menu' => $nama_menu,
                'harga' => $this->generateHarga(),
                'id_level_pedas' => $id_level_pedas,
                'deskripsi' => $this->deskripsi[array_rand($this->deskripsi)]
            ];

            $stmt = $this->conn->prepare(
                "INSERT INTO menu (id_tempat, nama_menu, harga, id_level_pedas, deskripsi) 
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isiis",
                $data['id_tempat'],
                $data['nama_menu'],
                $data['harga'],
                $data['id_level_pedas'],
                $data['deskripsi']
            );

            if ($stmt->execute()) {
                $createdIds[] = $this->conn->insert_id;
            }
        }

        return $createdIds;
    }

    /**
     * METHOD 4: CREATE WITH HARGA RANGE
     * Menu dengan range harga tertentu
     */
    public function createWithHargaRange($min, $max, $count = 5) {
        $createdIds = [];
        $tempatIds = $this->getActiveTempatMakanIds();

        if (empty($tempatIds)) {
            return []; // Tidak ada tempat makan
        }

        for ($i = 0; $i < $count; $i++) {
            $id_tempat = $tempatIds[array_rand($tempatIds)];

            $data = [
                'id_tempat' => $id_tempat,
                'nama_menu' => $this->namaMenu[array_rand($this->namaMenu)],
                'harga' => $this->generateHarga($min, $max),
                'id_level_pedas' => $this->levelPedasIds[array_rand($this->levelPedasIds)],
                'deskripsi' => $this->deskripsi[array_rand($this->deskripsi)]
            ];

            $stmt = $this->conn->prepare(
                "INSERT INTO menu (id_tempat, nama_menu, harga, id_level_pedas, deskripsi) 
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isiis",
                $data['id_tempat'],
                $data['nama_menu'],
                $data['harga'],
                $data['id_level_pedas'],
                $data['deskripsi']
            );

            if ($stmt->execute()) {
                $createdIds[] = $this->conn->insert_id;
            }
        }

        return $createdIds;
    }

    /**
     * Create menu untuk tempat makan tertentu
     */
    public function createForTempatMakan($id_tempat, $count = 3) {
        $createdIds = [];

        for ($i = 0; $i < $count; $i++) {
            $id = $this->create($id_tempat);
            if ($id) {
                $createdIds[] = $id;
            }
        }

        return $createdIds;
    }

    /**
     * Get total menu di database
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM menu");
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
}


