<?php
//file: admin/trips/delete.php
// fungsi: hapus trip

require_once '../../config/database.php';

//cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: ../../auth/login.php');
  exit();
}

// ambil id dari url
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
  //hapus trip dari database
  $sql = "DELETE FROM trips WHERE id = $id";
  if (mysqli_query($conn, $sql)) {
    $_SESSION['admin_success'] = "Trip berhasil dihapus!";
  } else {
    $_SESSION['admin_success'] = "Gagal menghapus trip!";
  }
}

header('Location: index.php');
exit();
?>