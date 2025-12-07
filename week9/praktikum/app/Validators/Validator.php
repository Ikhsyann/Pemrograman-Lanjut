<?php

/**
 * Validator Class - Builder Pattern
 * Week 7 - Validation Rules untuk Ayam Geprek Balikpapan
 * 
 * 6 Validation Rules:
 * - numeric() : Validasi harus angka murni
 * - between($min, $max) : Validasi nilai antara min dan max
 * - in($array) : Validasi nilai harus salah satu dari array
 * - unique($table, $column) : Validasi unique di database
 * - confirmed($field) : Validasi field konfirmasi sama
 * - dateFormat($format) : Validasi format tanggal
 */

require_once __DIR__ . '/../../config/database.php';

class Validator {
    private $data = [];
    private $errors = [];
    private $field = '';
    private $value = null;
    private $db;
    private $conn;
    private $excludeId = null;

    public function __construct($data = []) {
        $this->data = $data;
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Set field yang akan divalidasi
     */
    public function field($fieldName, $label = null) {
        $this->field = $fieldName;
        $this->value = $this->data[$fieldName] ?? null;
        
        // Set label untuk error message
        if ($label === null) {
            $label = ucwords(str_replace('_', ' ', $fieldName));
        }
        $this->label = $label;
        
        return $this;
    }

    /**
     * Set exclude ID untuk validasi unique (untuk update)
     */
    public function exclude($id) {
        $this->excludeId = $id;
        return $this;
    }

    /**
     * Validasi field harus diisi
     */
    public function required() {
        if (empty($this->value) && $this->value !== '0') {
            $this->errors[$this->field] = "{$this->label} harus diisi!";
        }
        return $this;
    }

    /**
     * RULE 1: NUMERIC
     * Validasi harus angka murni
     * Untuk: telepon, harga, stok, nilai_rating
     */
    public function numeric() {
        if (!empty($this->value) && !is_numeric($this->value)) {
            $this->errors[$this->field] = "{$this->label} harus berupa angka!";
        }
        return $this;
    }

    /**
     * RULE 2: BETWEEN
     * Validasi nilai antara min dan max
     * Untuk: nilai_rating (1-5), jam_buka dan jam_tutup (00:00 - 23:59)
     */
    public function between($min, $max) {
        if (!empty($this->value)) {
            // Untuk angka
            if (is_numeric($this->value)) {
                if ($this->value < $min || $this->value > $max) {
                    $this->errors[$this->field] = "{$this->label} harus antara {$min} dan {$max}!";
                }
            }
            // Untuk waktu (HH:MM)
            elseif (preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]/', $this->value)) {
                $time = strtotime($this->value);
                $minTime = strtotime($min);
                $maxTime = strtotime($max);
                
                if ($time < $minTime || $time > $maxTime) {
                    $this->errors[$this->field] = "{$this->label} harus antara {$min} dan {$max}!";
                }
            }
        }
        return $this;
    }

    /**
     * RULE 3: IN
     * Validasi nilai harus salah satu dari array
     * Untuk: id_lokasi (6 kecamatan), id_level_pedas (5 level)
     */
    public function in($allowedValues) {
        if (!empty($this->value) && !in_array($this->value, $allowedValues)) {
            $this->errors[$this->field] = "{$this->label} tidak valid!";
        }
        return $this;
    }

    /**
     * RULE 4: UNIQUE
     * Validasi unique di database
     * Untuk: telepon di tabel tempat_makan
     */
    public function unique($table, $column = null) {
        if (empty($this->value)) {
            return $this;
        }

        if ($column === null) {
            $column = $this->field;
        }

        $query = "SELECT id FROM {$table} WHERE {$column} = ?";
        
        // Jika ada excludeId (untuk update), exclude record tersebut
        if ($this->excludeId !== null) {
            $query .= " AND id != ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("si", $this->value, $this->excludeId);
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("s", $this->value);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $this->errors[$this->field] = "{$this->label} sudah digunakan!";
        }

        return $this;
    }

    /**
     * RULE 5: CONFIRMED
     * Validasi field konfirmasi harus sama
     * Untuk: password confirmation (jika ada user registration)
     */
    public function confirmed($confirmationField = null) {
        if ($confirmationField === null) {
            $confirmationField = $this->field . '_confirmation';
        }

        $confirmationValue = $this->data[$confirmationField] ?? null;

        if ($this->value !== $confirmationValue) {
            $this->errors[$this->field] = "{$this->label} dan konfirmasi tidak sama!";
        }

        return $this;
    }

    /**
     * RULE 6: DATE FORMAT
     * Validasi format tanggal
     * Untuk: tanggal_rating (yyyy-mm-dd)
     */
    public function dateFormat($format = 'Y-m-d') {
        if (empty($this->value)) {
            return $this;
        }

        // Konversi PHP date format ke regex pattern
        $patterns = [
            'Y-m-d' => '/^\d{4}-\d{2}-\d{2}$/',
            'd/m/Y' => '/^\d{2}\/\d{2}\/\d{4}$/',
            'd-m-Y' => '/^\d{2}-\d{2}-\d{4}$/',
            'Y/m/d' => '/^\d{4}\/\d{2}\/\d{2}$/',
        ];

        $pattern = $patterns[$format] ?? $patterns['Y-m-d'];

        if (!preg_match($pattern, $this->value)) {
            $this->errors[$this->field] = "{$this->label} harus dalam format {$format}!";
            return $this;
        }

        // Validasi apakah tanggal valid (tidak seperti 2024-02-30)
        $d = \DateTime::createFromFormat($format, $this->value);
        if (!$d || $d->format($format) !== $this->value) {
            $this->errors[$this->field] = "{$this->label} bukan tanggal yang valid!";
        }

        return $this;
    }

    /**
     * Validasi panjang minimum
     */
    public function minLength($length) {
        if (!empty($this->value) && strlen($this->value) < $length) {
            $this->errors[$this->field] = "{$this->label} minimal {$length} karakter!";
        }
        return $this;
    }

    /**
     * Validasi panjang maksimum
     */
    public function maxLength($length) {
        if (!empty($this->value) && strlen($this->value) > $length) {
            $this->errors[$this->field] = "{$this->label} maksimal {$length} karakter!";
        }
        return $this;
    }

    /**
     * Validasi format telepon Balikpapan (0542)
     */
    public function phoneBalikpapan() {
        if (!empty($this->value)) {
            if (!preg_match('/^0542/', $this->value)) {
                $this->errors[$this->field] = "{$this->label} harus dimulai dengan kode area Balikpapan (0542)!";
            }
        }
        return $this;
    }

    /**
     * Validasi format waktu (HH:MM)
     */
    public function timeFormat() {
        if (!empty($this->value)) {
            if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $this->value)) {
                $this->errors[$this->field] = "Format {$this->label} tidak valid! (contoh: 09:00)";
            }
        }
        return $this;
    }

    /**
     * Validasi waktu harus lebih besar dari field lain
     */
    public function afterTime($otherField) {
        if (!empty($this->value) && !empty($this->data[$otherField])) {
            if (strtotime($this->value) <= strtotime($this->data[$otherField])) {
                $otherLabel = ucwords(str_replace('_', ' ', $otherField));
                $this->errors[$this->field] = "{$this->label} harus lebih besar dari {$otherLabel}!";
            }
        }
        return $this;
    }

    /**
     * Get semua errors
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Check apakah validasi gagal (ada error)
     */
    public function fails() {
        return !empty($this->errors);
    }

    /**
     * Check apakah validasi berhasil (tidak ada error)
     */
    public function passes() {
        return empty($this->errors);
    }

    /**
     * Get data yang sudah divalidasi
     */
    public function validated() {
        return $this->data;
    }

    /**
     * Static method untuk membuat instance baru
     */
    public static function make($data) {
        return new self($data);
    }
}


