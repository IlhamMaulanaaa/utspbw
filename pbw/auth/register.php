<?php

//panggil file koneksi database
require_once '../config/database.php';

// variabel untuk menampilkan pesan
$pesan = '';
$tipe_pesan = '';

// proses registrasi ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  //ambil data dari form
  $nama = mysqli_real_escape_string($conn, trim($_POST['name']));
  $email = mysqli_real_escape_string($conn, trim($_POST['email']));
  $password = $_POST['password'];
  $konfirmasi_password = $_POST['confirm_password'];

  // validasi input
  $errors = [];

  if (empty($nama)) {
    $errors[] = "Nama harus diisi";
  }

  if (empty($email)) {
    $errors[] = "Email harus diisi";
  }

  if (strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter";
  }

  if ($password !== $konfirmasi_password) {
    $errors[] = "Konfirmasi password tidak cocok";
  }

  //cek apakah email sudah terdaftar
  if (empty($errors)) {
    $cek_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
      $errors[] = "Email sudah terdaftar";
    }
  }

  // simpan ke database jika tidak ada error
  if (empty($errors)) {

    //enkripsi password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    //query insert untuk menyimpan user baru
    $sql = "INSERT INTO users (name, email, password, created_at) 
                VALUES ('$nama', '$email', '$password_hash', NOW())";

    if (mysqli_query($conn, $sql)) {
      $pesan = "Registrasi berhasil! Silakan login.";
      $tipe_pesan = "success";
    } else {
      $pesan = "Gagal menyimpan data!";
      $tipe_pesan = "danger";
    }

  } else {
    $pesan = implode("<br>", $errors);
    $tipe_pesan = "danger";
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - GaMount</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      background: linear-gradient(135deg, #0C5C40, #1a7a5a);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .register-box {
      background: white;
      border-radius: 20px;
      padding: 40px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .register-box h2 {
      color: #0C5C40;
      text-align: center;
      margin-bottom: 30px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-register {
      background: #0C5C40;
      border: none;
      border-radius: 10px;
      padding: 12px;
      width: 100%;
      color: white;
      font-weight: bold;
    }

    .btn-register:hover {
      background: #0a4a34;
      color: white;
    }

    .back-link {
      position: absolute;
      top: 20px;
      left: 20px;
      color: white;
      text-decoration: none;
    }
  </style>
</head>

<body>
  <a href="../index.php" class="back-link">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>

  <div class="register-box">
    <h2><i class="bi bi-mountain"></i> GaMount</h2>
    <p class="text-center text-muted mb-4">Daftar akun baru</p>

    <!-- tampilkan pesan error/sukses -->
    <?php if (!empty($pesan)): ?>
      <div class="alert alert-<?php echo $tipe_pesan; ?>">
        <?php echo $pesan; ?>
      </div>
    <?php endif; ?>

    <!-- form registrasi -->
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" name="name" placeholder="Masukkan nama" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Minimal 6 karakter" required>
      </div>

      <div class="mb-4">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" class="form-control" name="confirm_password" placeholder="Ulangi password" required>
      </div>

      <button type="submit" class="btn btn-register">
        <i class="bi bi-person-plus"></i> Daftar
      </button>
    </form>

    <p class="text-center mt-4">
      Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </p>
  </div>
</body>

</html>