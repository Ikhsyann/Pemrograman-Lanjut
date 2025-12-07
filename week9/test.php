<?php
require_once __DIR__ . '/praktikum/config/database.php';

$db = new Database();
$conn = $db->getConnection();
if ($conn) {
    echo "Koneksi database berhasil!";
    $db->close();
} else {
    echo "Koneksi database gagal!";
}
echo "Koneksi berhasil!";
$conn->close();