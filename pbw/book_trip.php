<?php
// panggil file koneksi database
require_once 'config/database.php';

//cek login - user harus login dulu
if (!isset($_SESSION['user_id'])) {
  header('Location: auth/login.php');
  exit();
}

//proses booking ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  //ambil data dari form dan session
  $user_id = $_SESSION['user_id'];
  $trip_id = isset($_POST['trip_id']) ? (int) $_POST['trip_id'] : 0;
  $tanggal = isset($_POST['booking_date']) ? $_POST['booking_date'] : '';
  $peserta = isset($_POST['participants']) ? (int) $_POST['participants'] : 1;

  // validasi input
  $errors = [];

  if ($trip_id <= 0) {
    $errors[] = "Trip tidak valid";
  }

  if (empty($tanggal)) {
    $errors[] = "Tanggal harus diisi";
  }

  if ($peserta < 1 || $peserta > 20) {
    $errors[] = "Jumlah peserta harus 1-20 orang";
  }

  //ambil harga trip dari database
  $harga_trip = 0;
  if ($trip_id > 0) {
    $sql = "SELECT price FROM trips WHERE id = $trip_id AND is_active = 1";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
      $harga_trip = $row['price'];
    } else {
      $errors[] = "Trip tidak ditemukan";
    }
  }

  // simpan booking jika tidak ada error
  if (empty($errors)) {

    //hitung total harga
    $total_harga = $harga_trip * $peserta;

    // escape tanggal untuk keamanan
    $tanggal_safe = mysqli_real_escape_string($conn, $tanggal);

    //query insert untuk menyimpan booking
    $sql = "INSERT INTO bookings (user_id, trip_id, booking_date, participants, total_price, status) 
                VALUES ($user_id, $trip_id, '$tanggal_safe', $peserta, $total_harga, 'confirmed')";

    if (mysqli_query($conn, $sql)) {
      //booking berhasil - tampilkan popup sukses di homepage
      $_SESSION['booking_success'] = "Pesanan berhasil! Terima kasih telah memesan trip bersama GaMount.";
      header('Location: index.php');
      exit();
    } else {
      $_SESSION['booking_error'] = "Gagal membuat booking!";
      header('Location: index.php');
      exit();
    }

  } else {
    $_SESSION['booking_error'] = implode(", ", $errors);
    header('Location: index.php');
    exit();
  }

} else {
  //jika bukan post, redirect ke home
  header('Location: index.php');
  exit();
}
?>