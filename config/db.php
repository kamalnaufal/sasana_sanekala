<?php
// config/db.php

// Pengaturan untuk koneksi database
$db_host = 'localhost';     // Biasanya 'localhost'
$db_user = 'root';          // User database Anda
$db_pass = '';              // Password database Anda
$db_name = 'sanekala_db';   // Nama database yang sudah dibuat

// Membuat koneksi ke database menggunakan MySQLi
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    // Jika koneksi gagal, tampilkan pesan error dan hentikan script
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Mengatur karakter set ke utf8mb4 untuk mendukung berbagai karakter
$conn->set_charset("utf8mb4");

// Anda bisa menambahkan pengaturan lain di sini jika diperlukan
?>
