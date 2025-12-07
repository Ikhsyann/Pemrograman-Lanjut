<?php
/**
 * WEEK 8: BASE MIDDLEWARE CLASS
 * Abstract class untuk semua middleware
 */

abstract class Middleware {
    
    // Handle method yang harus diimplementasi oleh child class
    abstract public function handle($request = null);
    
    // Abort dengan HTTP status code
    protected function abort($code = 403, $message = null) {
        http_response_code($code);
        
        $messages = [
            403 => 'Forbidden',
            404 => 'Not Found',
            500 => 'Internal Server Error'
        ];
        
        $displayMessage = $message ?? ($messages[$code] ?? 'Error');
        
        die("<h1>Error {$code}</h1><p>{$displayMessage}</p>");
    }
    
    // Redirect helper
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
}
