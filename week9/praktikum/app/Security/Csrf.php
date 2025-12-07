<?php

/**
 * CSRF Protection Class
 * Week 7 - Protection Against Cross-Site Request Forgery
 * 
 * Methods:
 * - generateToken() : Buat token random, simpan di session
 * - verifyToken() : Cek token dari form sama dengan token di session
 * - getToken() : Get token dari session
 * - tokenField() : Generate hidden input field untuk form
 */

class Csrf {
    
    /**
     * Nama key untuk token di session
     */
    private static $tokenKey = 'csrf_token';

    /**
     * Nama field untuk token di form
     */
    private static $fieldName = 'csrf_token';

    /**
     * METHOD 1: GENERATE TOKEN
     * Buat token random, simpan di session
     * 
     * @return string Token yang di-generate
     */
    public static function generateToken() {
        // Start session jika belum
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Generate random token (32 bytes = 64 karakter hex)
        $token = bin2hex(random_bytes(32));

        // Simpan ke session
        $_SESSION[self::$tokenKey] = $token;

        return $token;
    }

    /**
     * METHOD 2: VERIFY TOKEN
     * Cek token dari form sama dengan token di session
     * 
     * @param string|null $token Token dari form (jika null, ambil dari POST)
     * @return bool True jika valid, False jika tidak
     */
    public static function verifyToken($token = null) {
        // Start session jika belum
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Jika token tidak diberikan, ambil dari POST
        if ($token === null) {
            $token = $_POST[self::$fieldName] ?? '';
        }

        // Cek apakah token ada di session
        if (!isset($_SESSION[self::$tokenKey])) {
            return false;
        }

        // Compare token (gunakan hash_equals untuk mencegah timing attack)
        $isValid = hash_equals($_SESSION[self::$tokenKey], $token);

        // Regenerate token setelah verifikasi (untuk one-time use)
        if ($isValid) {
            self::generateToken();
        }

        return $isValid;
    }

    /**
     * METHOD 3: GET TOKEN
     * Get token dari session, generate baru jika belum ada
     * 
     * @return string Token
     */
    public static function getToken() {
        // Start session jika belum
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Jika token belum ada, generate baru
        if (!isset($_SESSION[self::$tokenKey])) {
            return self::generateToken();
        }

        return $_SESSION[self::$tokenKey];
    }

    /**
     * METHOD 4: TOKEN FIELD
     * Generate hidden input field untuk form
     * 
     * @return string HTML input hidden
     */
    public static function tokenField() {
        $token = self::getToken();
        return '<input type="hidden" name="' . self::$fieldName . '" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * BONUS: Validate request dengan exception
     * Throw exception jika token tidak valid
     * 
     * @throws Exception
     */
    public static function validate() {
        if (!self::verifyToken()) {
            self::abort(403, 'CSRF Token Mismatch!');
        }
    }

    /**
     * BONUS: Abort dengan HTTP status code
     * 
     * @param int $code HTTP status code
     * @param string $message Error message
     */
    public static function abort($code = 403, $message = 'Forbidden') {
        http_response_code($code);
        
        // Output error page
        echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error ' . $code . '</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .error-container {
            text-align: center;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #e74c3c;
            text-shadow: 0 0 20px rgba(231, 76, 60, 0.5);
        }
        .error-message {
            font-size: 24px;
            margin: 20px 0;
            color: #ecf0f1;
        }
        .error-description {
            font-size: 16px;
            color: #bdc3c7;
            margin-bottom: 30px;
        }
        .btn-back {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background: #2980b9;
        }
        .shield-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="shield-icon">🛡️</div>
        <div class="error-code">' . $code . '</div>
        <div class="error-message">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>
        <div class="error-description">
            Request Anda ditolak karena alasan keamanan.<br>
            Token CSRF tidak valid atau sudah kadaluarsa.
        </div>
        <a href="javascript:history.back()" class="btn-back">← Kembali</a>
    </div>
</body>
</html>';
        
        exit;
    }

    /**
     * BONUS: Check apakah request method adalah POST
     */
    public static function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * BONUS: Protect POST request dengan CSRF
     * Gunakan di awal controller action yang handle POST
     */
    public static function protectPost() {
        if (self::isPost() && !self::verifyToken()) {
            self::abort(403, 'CSRF Token Mismatch!');
        }
    }

    /**
     * BONUS: Get field name
     */
    public static function getFieldName() {
        return self::$fieldName;
    }

    /**
     * BONUS: Regenerate token
     */
    public static function regenerate() {
        return self::generateToken();
    }

    /**
     * BONUS: Clear token dari session
     */
    public static function clear() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION[self::$tokenKey])) {
            unset($_SESSION[self::$tokenKey]);
        }
    }
}


