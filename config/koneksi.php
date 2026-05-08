<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_lab_komputer";

// 1. Konek ke MySQL tanpa spesifik database dulu
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Koneksi MySQL gagal: " . mysqli_connect_error());
}

// 2. Buat database jika belum ada
$sqlCreateDB = "CREATE DATABASE IF NOT EXISTS $db";
mysqli_query($conn, $sqlCreateDB);

// 3. Pilih database
mysqli_select_db($conn, $db);

// 4. Buat table inventaris jika belum ada
$sqlCreateTable = "CREATE TABLE IF NOT EXISTS inventaris (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(255) NOT NULL,
    kode_aset VARCHAR(100) NOT NULL,
    kondisi ENUM('Baik', 'Rusak', 'Perbaikan') NOT NULL,
    stok INT NOT NULL,
    tgl_update DATE NOT NULL
)";
mysqli_query($conn, $sqlCreateTable);

// 5. Buat table users jika belum ada
$sqlCreateUsers = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_pic VARCHAR(255) DEFAULT 'assets/Export/profile.jpg',
    banner_pic VARCHAR(255) DEFAULT 'assets/Export/dropdown.jpg'
)";
mysqli_query($conn, $sqlCreateUsers);
?>