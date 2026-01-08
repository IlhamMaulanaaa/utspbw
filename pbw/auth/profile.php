<?php

//panggil file koneksi database
require_once '../config/database.php';

// cek login
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

$pesan = '';
$tipe_pesan = '';

//proses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_baru = mysqli_real_escape_string($conn, trim($_POST['name']));
  $telepon = mysqli_real_escape_string($conn, trim($_POST['phone']));

  $sql = "UPDATE users SET name = '$nama_baru', phone = '$telepon' WHERE id = $user_id";

  if (mysqli_query($conn, $sql)) {
    $_SESSION['user_name'] = $nama_baru;
    $user_name = $nama_baru;
    $pesan = "Profil berhasil diperbarui!";
    $tipe_pesan = "success";
  } else {
    $pesan = "Gagal update profil!";
    $tipe_pesan = "danger";
  }
}

// ambil data user
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya - GaMount</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f5;
    }

    .navbar-custom {
      background: #0C5C40;
    }

    .navbar-custom .navbar-brand,
    .navbar-custom .nav-link {
      color: white;
    }

    .container-profile {
      max-width: 600px;
      margin: 30px auto;
      padding: 0 15px;
    }

    .profile-header {
      background: linear-gradient(135deg, #0C5C40, #1a7a5a);
      border-radius: 15px;
      padding: 40px;
      color: white;
      text-align: center;
      margin-bottom: 25px;
    }

    .avatar {
      width: 100px;
      height: 100px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px;
      font-size: 3rem;
    }

    .card-profile {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-save {
      background: #0C5C40;
      border: none;
      border-radius: 10px;
      padding: 12px 30px;
      color: white;
    }

    .btn-save:hover {
      background: #0a4a34;
      color: white;
    }
  </style>
</head>

<body>
  <!-- navbar -->
  <nav class="navbar navbar-custom">
    <div class="container">
      <a class="navbar-brand" href="../index.php">
        <i class="bi bi-mountain"></i> GaMount
      </a>
      <div class="d-flex gap-3">
        <a href="../index.php" class="nav-link"><i class="bi bi-house"></i> Beranda</a>
        <a href="pesanan.php" class="nav-link"><i class="bi bi-journal"></i> Pesanan</a>
        <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </nav>

  <div class="container-profile">
    <!-- header profil -->
    <div class="profile-header">
      <div class="avatar">
        <i class="bi bi-person-fill"></i>
      </div>
      <h3><?php echo htmlspecialchars($user_name); ?></h3>
      <p class="mb-0"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($user_email); ?></p>
    </div>

    <?php if (!empty($pesan)): ?>
      <div class="alert alert-<?php echo $tipe_pesan; ?>">
        <?php echo $pesan; ?>
      </div>
    <?php endif; ?>

    <!-- form edit profil -->
    <div class="card-profile">
      <h5 class="mb-4"><i class="bi bi-person-gear"></i> Edit Profil</h5>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($user['name']); ?>"
            required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
          <small class="text-muted">Email tidak dapat diubah</small>
        </div>

        <div class="mb-3">
          <label class="form-label">No. Telepon</label>
          <input type="tel" class="form-control" name="phone"
            value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="08xxxxxxxxxx">
        </div>

        <button type="submit" class="btn btn-save">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>