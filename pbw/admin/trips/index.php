<?php
//file: admin/trips/index.php
// fungsi: daftar semua trips

require_once '../../config/database.php';

//cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: ../../auth/login.php');
  exit();
}

// ambil semua trips
$sql = "SELECT * FROM trips ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$trips = [];
while ($row = mysqli_fetch_assoc($result)) {
  $trips[] = $row;
}

//cek pesan sukses
$pesan = '';
if (isset($_SESSION['admin_success'])) {
  $pesan = $_SESSION['admin_success'];
  unset($_SESSION['admin_success']);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Trips - Admin GaMount</title>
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

    .card-table {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .trip-image {
      width: 80px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
    }

    .badge-active {
      background: #28a745;
    }

    .badge-inactive {
      background: #dc3545;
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
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2>Kelola Trips</h2>
        <p class="text-muted mb-0">Atur daftar trip pendakian</p>
      </div>
      <a href="create.php" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Tambah Trip
      </a>
    </div>

    <?php if ($pesan): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <?php echo $pesan; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card-table">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Gambar</th>
            <th>Nama Trip</th>
            <th>Harga</th>
            <th>Durasi</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($trips)): ?>
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">
                Belum ada trip. <a href="create.php">Tambah trip baru</a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($trips as $trip): ?>
              <tr>
                <td>
                  <img src="<?php echo htmlspecialchars($trip['image_url']); ?>" class="trip-image"
                    alt="<?php echo htmlspecialchars($trip['title']); ?>">
                </td>
                <td>
                  <strong>
                    <?php echo htmlspecialchars($trip['title']); ?>
                  </strong>
                  <br>
                  <small class="text-muted">
                    <?php echo substr(htmlspecialchars($trip['description']), 0, 50); ?>...
                  </small>
                </td>
                <td>Rp
                  <?php echo number_format($trip['price'], 0, ',', '.'); ?>
                </td>
                <td>
                  <?php echo htmlspecialchars($trip['duration']); ?>
                </td>
                <td>
                  <?php if ($trip['is_active']): ?>
                    <span class="badge badge-active">Aktif</span>
                  <?php else: ?>
                    <span class="badge badge-inactive">Nonaktif</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="edit.php?id=<?php echo $trip['id']; ?>" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="delete.php?id=<?php echo $trip['id']; ?>" class="btn btn-sm btn-danger"
                    onclick="return confirm('Yakin ingin menghapus trip ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>