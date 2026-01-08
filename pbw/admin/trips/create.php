<?php
//file: admin/trips/create.php
// fungsi: form tambah trip baru

require_once '../../config/database.php';

//cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: ../../auth/login.php');
  exit();
}

$pesan = '';
$tipe_pesan = '';

// proses tambah trip
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = mysqli_real_escape_string($conn, trim($_POST['title']));
  $description = mysqli_real_escape_string($conn, trim($_POST['description']));
  $price = (float) $_POST['price'];
  $duration = mysqli_real_escape_string($conn, trim($_POST['duration']));
  $image_url = mysqli_real_escape_string($conn, trim($_POST['image_url']));
  $is_active = isset($_POST['is_active']) ? 1 : 0;

  //validasi
  if (empty($title) || empty($description) || $price <= 0) {
    $pesan = "Semua field wajib diisi!";
    $tipe_pesan = "danger";
  } else {
    $sql = "INSERT INTO trips (title, description, price, duration, image_url, is_active) 
                VALUES ('$title', '$description', $price, '$duration', '$image_url', $is_active)";

    if (mysqli_query($conn, $sql)) {
      $_SESSION['admin_success'] = "Trip berhasil ditambahkan!";
      header('Location: index.php');
      exit();
    } else {
      $pesan = "Gagal menambahkan trip!";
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
  <title>Tambah Trip - Admin GaMount</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
    }

    .sidebar {
      background: linear-gradient(180deg, #1a1a2e, #16213e);
      min-height: 100vh;
      padding: 20px;
      position: fixed;
      width: 250px;
    }

    .sidebar .brand {
      color: white;
      font-size: 1.5rem;
      font-weight: bold;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar .nav-link {
      color: rgba(255, 255, 255, 0.7);
      padding: 12px 15px;
      border-radius: 10px;
      margin-bottom: 5px;
      transition: all 0.3s;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .sidebar .nav-link i {
      margin-right: 10px;
      width: 20px;
    }

    .main-content {
      margin-left: 250px;
      padding: 30px;
    }

    .form-card {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      max-width: 700px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .form-control:focus {
      border-color: #0C5C40;
      box-shadow: 0 0 0 0.2rem rgba(12, 92, 64, 0.25);
    }

    .preview-image {
      max-width: 100%;
      max-height: 200px;
      border-radius: 10px;
      margin-top: 10px;
      display: none;
    }
  </style>
</head>

<body>
  <!-- sidebar -->
  <div class="sidebar">
    <div class="brand">
      <i class="bi bi-mountain"></i> GaMount
      <small class="d-block" style="font-size: 0.7rem; opacity: 0.7;">Admin Panel</small>
    </div>

    <nav class="nav flex-column">
      <a href="../dashboard.php" class="nav-link">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a href="index.php" class="nav-link active">
        <i class="bi bi-compass"></i> Kelola Trips
      </a>
      <hr style="border-color: rgba(255,255,255,0.1);">
      <a href="../../index.php" class="nav-link" target="_blank">
        <i class="bi bi-globe"></i> Lihat Website
      </a>
      <a href="../../auth/logout.php" class="nav-link text-danger">
        <i class="bi bi-box-arrow-left"></i> Logout
      </a>
    </nav>
  </div>

  <!-- main content -->
  <div class="main-content">
    <div class="mb-4">
      <a href="index.php" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>

    <h2 class="mb-4">Tambah Trip Baru</h2>

    <?php if (!empty($pesan)): ?>
      <div class="alert alert-<?php echo $tipe_pesan; ?> alert-dismissible fade show" style="max-width: 700px;">
        <?php echo $pesan; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- form create trip -->
    <div class="form-card">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Nama Trip <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="title" placeholder="Contoh: Ranu Kumbolo" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
          <textarea class="form-control" name="description" rows="4" placeholder="Deskripsi tentang trip ini..."
            required></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="price" placeholder="699000" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Durasi</label>
            <input type="text" class="form-control" name="duration" placeholder="2 Hari 1 Malam">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">URL Gambar</label>
          <input type="url" class="form-control" name="image_url" id="imageUrl"
            placeholder="https://example.com/image.jpg" onchange="previewImage()">
          <img id="preview" class="preview-image" alt="Preview">
        </div>

        <div class="mb-4">
          <div class="form-check">
            <input type="checkbox" class="form-check-input" name="is_active" id="isActive" checked>
            <label class="form-check-label" for="isActive">Aktif (tampilkan di website)</label>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle"></i> Simpan Trip
          </button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function previewImage() {
      const url = document.getElementById('imageUrl').value;
      const preview = document.getElementById('preview');
      if (url) {
        preview.src = url;
        preview.style.display = 'block';
      } else {
        preview.style.display = 'none';
      }
    }
  </script>
</body>

</html>