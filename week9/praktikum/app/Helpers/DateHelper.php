<?php

/**
 * DateHelper Class
 * Week 7 - Helper untuk manipulasi tanggal
 * 
 * 5 Methods:
 * - format($date, $format) : Convert format tanggal
 * - daysSince($date) : Hitung berapa hari sejak tanggal tertentu
 * - diffHuman($date) : Format tanggal human-readable ("3 minggu yang lalu")
 * - toMysql($date) : Convert ke format MySQL (YYYY-MM-DD)
 * - isWeekend($date) : Cek apakah tanggal jatuh di weekend
 */

class DateHelper {
    
    // Nama bulan dalam Bahasa Indonesia
    private static $bulanIndo = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    // Nama hari dalam Bahasa Indonesia
    private static $hariIndo = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];

    /**
     * METHOD 1: FORMAT
     * Convert format tanggal
     * Convert: "2024-10-01" → "01 Oktober 2024"
     * Gunakan di: Tampilan tanggal_rating
     */
    public static function format($date, $format = 'd F Y') {
        if (empty($date)) {
            return '';
        }

        try {
            $timestamp = strtotime($date);
            
            if ($timestamp === false) {
                return $date; // Return original jika gagal parse
            }

            // Replace bulan Inggris dengan Indonesia
            $formatted = date($format, $timestamp);
            
            // Ganti nama bulan
            foreach (self::$bulanIndo as $num => $nama) {
                $englishMonth = date('F', mktime(0, 0, 0, $num, 1));
                $formatted = str_replace($englishMonth, $nama, $formatted);
            }

            // Ganti nama hari
            foreach (self::$hariIndo as $eng => $indo) {
                $formatted = str_replace($eng, $indo, $formatted);
            }

            return $formatted;
        } catch (Exception $e) {
            return $date;
        }
    }

    /**
     * METHOD 2: DAYS SINCE (pengganti AGE)
     * Hitung berapa hari sejak tanggal tertentu
     * Gunakan di: Hitung berapa hari sejak rating dibuat
     */
    public static function daysSince($date) {
        if (empty($date)) {
            return 0;
        }

        try {
            $dateTime = new DateTime($date);
            $now = new DateTime();
            $diff = $now->diff($dateTime);
            
            return (int) $diff->days;
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * METHOD 3: DIFF HUMAN
     * Format tanggal human-readable
     * "2024-10-01" → "3 minggu yang lalu"
     * Gunakan di: Tampilan created_at atau deleted_at
     */
    public static function diffHuman($date) {
        if (empty($date)) {
            return '';
        }

        try {
            $timestamp = strtotime($date);
            $now = time();
            $diff = $now - $timestamp;

            // Jika di masa depan
            if ($diff < 0) {
                $diff = abs($diff);
                $suffix = 'dari sekarang';
            } else {
                $suffix = 'yang lalu';
            }

            // Detik
            if ($diff < 60) {
                return 'Baru saja';
            }

            // Menit
            if ($diff < 3600) {
                $minutes = floor($diff / 60);
                return $minutes . ' menit ' . $suffix;
            }

            // Jam
            if ($diff < 86400) {
                $hours = floor($diff / 3600);
                return $hours . ' jam ' . $suffix;
            }

            // Hari
            if ($diff < 604800) {
                $days = floor($diff / 86400);
                return $days . ' hari ' . $suffix;
            }

            // Minggu
            if ($diff < 2592000) {
                $weeks = floor($diff / 604800);
                return $weeks . ' minggu ' . $suffix;
            }

            // Bulan
            if ($diff < 31536000) {
                $months = floor($diff / 2592000);
                return $months . ' bulan ' . $suffix;
            }

            // Tahun
            $years = floor($diff / 31536000);
            return $years . ' tahun ' . $suffix;

        } catch (Exception $e) {
            return $date;
        }
    }

    /**
     * METHOD 4: TO MYSQL
     * Convert ke format MySQL (YYYY-MM-DD)
     * Convert: "01/10/2024" → "2024-10-01"
     * Gunakan di: Sebelum insert ke database
     */
    public static function toMysql($date, $inputFormat = 'd/m/Y') {
        if (empty($date)) {
            return null;
        }

        try {
            // Jika sudah format MySQL, return aja
            if (preg_match('/^\d{4}-\d{2}-\d{2}/', $date)) {
                return $date;
            }

            // Parse dari format input
            $dateTime = DateTime::createFromFormat($inputFormat, $date);
            
            if ($dateTime === false) {
                // Coba parse dengan strtotime
                $timestamp = strtotime($date);
                if ($timestamp !== false) {
                    return date('Y-m-d', $timestamp);
                }
                return null;
            }

            return $dateTime->format('Y-m-d');
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * METHOD 5: IS WEEKEND
     * Cek apakah tanggal jatuh di weekend (Sabtu/Minggu)
     * Gunakan di: Filter "Rating yang dibuat saat weekend"
     */
    public static function isWeekend($date) {
        if (empty($date)) {
            return false;
        }

        try {
            $timestamp = strtotime($date);
            $dayOfWeek = date('N', $timestamp); // 1 (Senin) - 7 (Minggu)
            
            // 6 = Sabtu, 7 = Minggu
            return ($dayOfWeek == 6 || $dayOfWeek == 7);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * BONUS: Get nama hari dalam bahasa Indonesia
     */
    public static function getDayName($date) {
        if (empty($date)) {
            return '';
        }

        try {
            $timestamp = strtotime($date);
            $dayName = date('l', $timestamp);
            
            return self::$hariIndo[$dayName] ?? $dayName;
        } catch (Exception $e) {
            return '';
        }
    }

    /**
     * BONUS: Get nama bulan dalam bahasa Indonesia
     */
    public static function getMonthName($monthNumber) {
        return self::$bulanIndo[$monthNumber] ?? '';
    }

    /**
     * BONUS: Format tanggal lengkap (Hari, Tanggal Bulan Tahun)
     */
    public static function formatLengkap($date) {
        if (empty($date)) {
            return '';
        }

        try {
            $timestamp = strtotime($date);
            $dayName = self::getDayName($date);
            $formatted = self::format($date, 'd F Y');
            
            return $dayName . ', ' . $formatted;
        } catch (Exception $e) {
            return $date;
        }
    }

    /**
     * BONUS: Cek apakah tanggal valid
     */
    public static function isValid($date, $format = 'Y-m-d') {
        if (empty($date)) {
            return false;
        }

        try {
            $dateTime = DateTime::createFromFormat($format, $date);
            return $dateTime && $dateTime->format($format) === $date;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * BONUS: Get tanggal hari ini
     */
    public static function today($format = 'Y-m-d') {
        return date($format);
    }

    /**
     * BONUS: Get tanggal kemarin
     */
    public static function yesterday($format = 'Y-m-d') {
        return date($format, strtotime('-1 day'));
    }

    /**
     * BONUS: Get tanggal besok
     */
    public static function tomorrow($format = 'Y-m-d') {
        return date($format, strtotime('+1 day'));
    }

    /**
     * BONUS: Add days ke tanggal
     */
    public static function addDays($date, $days) {
        if (empty($date)) {
            return null;
        }

        try {
            $timestamp = strtotime($date);
            return date('Y-m-d', strtotime("+{$days} days", $timestamp));
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * BONUS: Subtract days dari tanggal
     */
    public static function subDays($date, $days) {
        if (empty($date)) {
            return null;
        }

        try {
            $timestamp = strtotime($date);
            return date('Y-m-d', strtotime("-{$days} days", $timestamp));
        } catch (Exception $e) {
            return null;
        }
    }
}


