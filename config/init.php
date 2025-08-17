<?php
// config/init.php

// Memulai session
// Session digunakan untuk menyimpan data pengguna setelah login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Mengincludekan file koneksi database
// require_once 'db.php'; // Kita akan aktifkan ini nanti saat digabungkan

// Mengincludekan file fungsi
// require_once __DIR__ . '/../functions.php'; // Kita akan aktifkan ini nanti

// Anda bisa menambahkan pengaturan zona waktu atau konfigurasi global lainnya di sini
date_default_timezone_set('Asia/Jakarta');

?>
