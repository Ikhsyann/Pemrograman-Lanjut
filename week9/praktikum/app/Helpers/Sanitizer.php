<?php

/**
 * Sanitizer Class
 * Week 7 - Data Sanitization untuk Input User
 * 
 * 3 Methods:
 * - phone($value) : Bersihkan nomor telepon (hanya angka)
 * - name($value) : Bersihkan nama (capitalize, hapus angka)
 * - alphanumeric($value) : Hanya huruf dan angka
 */

class Sanitizer {
    
    /**
     * METHOD 1: PHONE
     * Bersihkan nomor telepon - hanya angka
     * Input: "0542-123-456" atau "+62 542 123456"
     * Output: "0542123456"
     * Gunakan di: Form tambah/edit Tempat Makan (field telepon)
     */
    public static function phone($value) {
        if (empty($value)) {
            return $value;
        }

        // Hapus semua karakter selain angka
        $cleaned = preg_replace('/[^0-9]/', '', $value);

        // Jika dimulai dengan +62, ubah ke 0
        if (substr($cleaned, 0, 2) == '62') {
            $cleaned = '0' . substr($cleaned, 2);
        }

        return $cleaned;
    }

    /**
     * METHOD 2: NAME
     * Bersihkan nama - capitalize, hapus angka
     * Input: "geprek BENSU 123"
     * Output: "Geprek Bensu"
     * Gunakan di: Field nama_tempat, nama_pemberi (rating)
     */
    public static function name($value) {
        if (empty($value)) {
            return $value;
        }

        // Hapus angka
        $cleaned = preg_replace('/[0-9]/', '', $value);

        // Hapus karakter spesial kecuali spasi dan tanda hubung
        $cleaned = preg_replace('/[^a-zA-Z\s\-]/', '', $cleaned);

        // Hapus spasi berlebih
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        // Trim
        $cleaned = trim($cleaned);

        // Capitalize setiap kata
        $cleaned = ucwords(strtolower($cleaned));

        return $cleaned;
    }

    /**
     * METHOD 3: ALPHANUMERIC
     * Hanya huruf dan angka
     * Input: "Menu #1 @Spesial!"
     * Output: "Menu1Spesial"
     * Gunakan di: Field yang tidak boleh ada karakter spesial
     */
    public static function alphanumeric($value) {
        if (empty($value)) {
            return $value;
        }

        // Hapus semua karakter selain huruf dan angka
        $cleaned = preg_replace('/[^a-zA-Z0-9]/', '', $value);

        return $cleaned;
    }

    /**
     * BONUS: Sanitize string umum
     * Hapus HTML tags dan trim
     */
    public static function string($value) {
        if (empty($value)) {
            return $value;
        }

        // Strip HTML tags
        $cleaned = strip_tags($value);

        // Trim
        $cleaned = trim($cleaned);

        return $cleaned;
    }

    /**
     * BONUS: Sanitize email
     */
    public static function email($value) {
        if (empty($value)) {
            return $value;
        }

        // Filter email
        $cleaned = filter_var($value, FILTER_SANITIZE_EMAIL);

        return $cleaned;
    }

    /**
     * BONUS: Sanitize integer
     */
    public static function integer($value) {
        if (empty($value)) {
            return $value;
        }

        return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * BONUS: Sanitize float
     */
    public static function float($value) {
        if (empty($value)) {
            return $value;
        }

        return (float) filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    /**
     * Sanitize URL
     */
    public static function url($value) {
        if (empty($value)) {
            return $value;
        }

        return filter_var($value, FILTER_SANITIZE_URL);
    }

    /**
     * Escape HTML untuk output (prevent XSS)
     */
    public static function escape($value) {
        if (empty($value)) {
            return $value;
        }

        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize array (rekursif)
     */
    public static function array($data, $method = 'string') {
        if (!is_array($data)) {
            return $data;
        }

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = self::array($value, $method);
            } else {
                if (method_exists(self::class, $method)) {
                    $data[$key] = self::$method($value);
                } else {
                    $data[$key] = self::string($value);
                }
            }
        }

        return $data;
    }
}


