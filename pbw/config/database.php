<?php


$host = 'localhost';    // Alamat server database
$user = 'root';         // Username database
$pass = '';             // Password database (kosong untuk Laragon)
$nama_db = 'pbw';       // Nama database



$conn = mysqli_connect($host, $user, $pass, $nama_db);

if (!$conn) {
  die("Koneksi database gagal!");
}

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>