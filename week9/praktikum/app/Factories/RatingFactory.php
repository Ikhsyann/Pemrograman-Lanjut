<?php

/**
 * RatingFactory - Factory Pattern
 * Week 7 - Generate Data Dummy untuk Rating
 * 
 * Methods:
 * - create() : Buat 1 rating random
 * - createMany($count) : Buat banyak rating sekaligus
 * - createForTempatMakan($id_tempat, $count) : Buat rating untuk tempat makan tertentu
 */

require_once __DIR__ . '/../../config/database.php';

class RatingFactory {
    private $db;
    private $conn;

    // Data dummy nama pemberi rating
    private $namaPemberi = [
        'Ahmad Rizki', 'Budi Santoso', 'Cahya Pratama', 'Dedi Kurniawan', 'Eka Saputra',
        'Fajar Hidayat', 'Gita Permata', 'Hendra Wijaya', 'Indah Sari', 'Joko Widodo',
        'Kiki Amalia', 'Lina Marlina', 'Maya Sari', 'Nina Agustin', 'Oki Setiana',
        'Putri Andini', 'Qori Sandioriva', 'Rina Susanti', 'Siti Nurhaliza', 'Taufik Hidayat',
        'Usman Harun', 'Vina Panduwinata', 'Wawan Setiawan', 'Xena Xenita', 'Yanto Basna',
        'Zainal Abidin', 'Adi Nugroho', 'Bambang Pamungkas', 'Cindy Claudia', 'Dina Mariana',
        'Erick Thohir', 'Fikri Hakim', 'Gina Istikhanah', 'Hanif Sjahbandi', 'Iis Dahlia',
        'Jajang Nurjaman', 'Kikan Namara', 'Lukman Sardi', 'Maudy Ayunda', 'Naysilla Mirdad',
        'Oscar Lawalata', 'Prisia Nasution', 'Quincy Gelderbloem', 'Reza Rahadian', 'Sherina Munaf'
    ];

    // Data dummy komentar positif
    private $komentarPositif = [
        'Ayam gepreknya enak banget! Sambalnya mantap!',
        'Tempatnya bersih, pelayanan ramah, makanannya lezat!',
        'Harga terjangkau, rasa juara! Recommended!',
        'Porsinya besar, rasanya enak, pasti balik lagi!',
        'Sambalnya pedas banget, suka! Ayamnya crispy!',
        'Geprek terbaik yang pernah aku coba di Balikpapan!',
        'Murah meriah tapi rasanya gak murahan!',
        'Tempatnya nyaman, cocok buat nongkrong!',
        'Makanannya selalu fresh dan enak!',
        'Pelayanannya cepat, rasanya konsisten!',
        'Sambalnya bikin nagih! Pedes mantap!',
        'Worth it banget! Porsi gede, harga oke!',
        'Ayamnya renyah, sambalnya fresh, juara!',
        'Langganan di sini karena rasanya enak!',
        'Menu favoritku! Selalu puas makan di sini!',
        'Geprek dengan sambal terenak se-Balikpapan!',
        'Harganya bersahabat, rasanya bikin ketagihan!',
        'Tempatnya strategis, parkir luas, makanan enak!',
        'Gak pernah mengecewakan! Always good!',
        'Sambel matahnya fresh banget! Mantap!'
    ];

    private $komentarNetral = [
        'Lumayan enak, harganya standar',
        'Rasanya oke, porsinya pas',
        'Tempatnya biasa aja, tapi makanannya lumayan',
        'Harga dan rasa sesuai, worth to try',
        'Standard lah untuk geprek di Balikpapan'
    ];

    private $komentarNegatif = [
        'Agak lama nunggu pesanannya',
        'Sambalnya kurang pedas menurutku',
        'Tempatnya agak sempit',
        'Harganya sedikit mahal',
        'Porsinya agak kecil'
    ];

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
     * Generate random tanggal dalam 6 bulan terakhir
     */
    private function generateTanggal() {
        $daysAgo = rand(0, 180); // 0-180 hari yang lalu
        $timestamp = strtotime("-{$daysAgo} days");
        return date('Y-m-d', $timestamp);
    }

    /**
     * Generate random rating dan komentar yang sesuai
     */
    private function generateRatingAndKomentar() {
        $rating = rand(1, 5);
        
        if ($rating >= 4) {
            $komentar = $this->komentarPositif[array_rand($this->komentarPositif)];
        } elseif ($rating == 3) {
            $komentar = $this->komentarNetral[array_rand($this->komentarNetral)];
        } else {
            $komentar = $this->komentarNegatif[array_rand($this->komentarNegatif)];
        }

        return ['rating' => $rating, 'komentar' => $komentar];
    }

    /**
     * METHOD 1: CREATE
     * Buat 1 rating random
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

        $ratingData = $this->generateRatingAndKomentar();

        $data = [
            'id_tempat' => $id_tempat,
            'nama_pemberi' => $this->namaPemberi[array_rand($this->namaPemberi)],
            'nilai_rating' => $ratingData['rating'],
            'komentar' => $ratingData['komentar'],
            'tanggal_rating' => $this->generateTanggal()
        ];

        $stmt = $this->conn->prepare(
            "INSERT INTO rating (id_tempat, nama_pemberi, nilai_rating, komentar, tanggal_rating) 
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isiss",
            $data['id_tempat'],
            $data['nama_pemberi'],
            $data['nilai_rating'],
            $data['komentar'],
            $data['tanggal_rating']
        );

        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }

        return false;
    }

    /**
     * METHOD 2: CREATE MANY
     * Buat banyak rating sekaligus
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
     * METHOD 3: CREATE FOR TEMPAT MAKAN
     * Buat rating untuk tempat makan tertentu
     */
    public function createForTempatMakan($id_tempat, $count = 5) {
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
     * Get total rating di database
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM rating");
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
}


