<?php
require_once '../config/database.php';

// variabel untuk menampilkan pesan error/sukses
$pesan  = '';
$tipe_pesan = '';

//cek apakah user sudah login
if (isset($_SESSION['user_id'])) {
  header('Location: ../index.php');
  exit();
}

// proses login ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  //ambil data dari form
  $email = mysqli_real_escape_string($conn, trim($_POST['email']));
  $password = $_POST['password'];

  // validasi input
  if (empty($email) || empty($password)) {
    $pesan  = "Email dan password harus diisi!";
    $tipe_pesan = "danger";
  } else {

    //cari user berdasarkan email di database
    $sql    = "SELECT id, name, email, password FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    //cek apakah email ditemukan
    if ($email === 'admin@gmail.com' && $password === 'admin123') {
      $_SESSION['admin_logged_in'] = true;
      $_SESSION['admin_email'] = $email;
      header('Location: ../admin/dashboard.php');
      exit();
    } else if (mysqli_num_rows($result) === 1) {
      $user = mysqli_fetch_assoc($result);

      // verifikasi password
      if (password_verify($password, $user['password'])) {

        //password cocok - simpan data ke session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        //redirect ke halaman utama
        header('Location: ../index.php');
        exit();

      } else {
        $pesan      = "Password salah!";
        $tipe_pesan = "danger";
      }
    } else {
      $pesan      = "Email tidak terdaftar!";
      $tipe_pesan = "danger";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - GaMount</title>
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

    .login-box {
      background: white;
      border-radius: 20px;
      padding: 40px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .login-box h2 {
      color: #0C5C40;
      text-align: center;
      margin-bottom: 30px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-login {
      background: #0C5C40;
      border: none;
      border-radius: 10px;
      padding: 12px;
      width: 100%;
      color: white;
      font-weight: bold;
    }

    .btn-login:hover {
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

  <div class="login-box">
    <h2><i class="bi bi-mountain"></i> GaMount</h2>
    <p class="text-center text-muted mb-4">Masuk ke akun Anda</p>

    <!-- tampilkan pesan error/sukses -->
    <?php if (!empty($pesan)): ?>
      <div class="alert alert-<?php echo $tipe_pesan; ?>">
        <?php echo $pesan; ?>
      </div>
    <?php endif; ?>

    <!-- form login -->
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
      </div>

      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
      </div>

      <button type="submit" class="btn btn-login">
        <i class="bi bi-box-arrow-in-right"></i> Masuk
      </button>
    </form>

    <p class="text-center mt-4">
      Belum punya akun? <a href="register.php">Daftar di sini</a>
    </p>
  </div>
</body>

</html>