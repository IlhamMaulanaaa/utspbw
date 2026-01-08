<?php

require_once '../config/database.php';

//cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: ../auth/login.php');
  exit();
}

// ambil statistik

//total trips
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM trips");
$total_trips = mysqli_fetch_assoc($result)['total'];

// total users
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$total_users = mysqli_fetch_assoc($result)['total'];

//total bookings
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings");
$total_bookings = mysqli_fetch_assoc($result)['total'];

// booking pending
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$pending_bookings = mysqli_fetch_assoc($result)['total'];

//booking confirmed
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status = 'confirmed'");
$confirmed_bookings = mysqli_fetch_assoc($result)['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - GaMount</title>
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

    .stat-card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: all 0.3s;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
      width: 60px;
      height: 60px;
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .stat-icon.trips {
      background: rgba(12, 92, 64, 0.1);
      color: #0C5C40;
    }

    .stat-icon.users {
      background: rgba(0, 123, 255, 0.1);
      color: #007bff;
    }

    .stat-icon.bookings {
      background: rgba(255, 193, 7, 0.1);
      color: #ffc107;
    }

    .quick-actions {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .action-btn {
      padding: 15px 25px;
      border-radius: 10px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s;
    }

    .action-btn:hover {
      transform: translateY(-2px);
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
      <a href="dashboard.php" class="nav-link active">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a href="trips/index.php" class="nav-link">
        <i class="bi bi-compass"></i> Kelola Trips
      </a>
      <hr style="border-color: rgba(255,255,255,0.1);">
      <a href="../index.php" class="nav-link" target="_blank">
        <i class="bi bi-globe"></i> Lihat Website
      </a>
      <a href="../auth/logout.php" class="nav-link text-danger">
        <i class="bi bi-box-arrow-left"></i> Logout
      </a>
    </nav>
  </div>

  <!-- main content -->
  <div class="main-content">
    <h2 class="mb-4">Dashboard</h2>
    <p class="text-muted mb-4">Selamat datang di Admin Panel GaMount!</p>

    <!-- statistik -->
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h3 class="mb-1"><?php echo $total_trips; ?></h3>
              <p class="text-muted mb-0">Total Trips</p>
            </div>
            <div class="stat-icon trips">
              <i class="bi bi-compass"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h3 class="mb-1"><?php echo $total_users; ?></h3>
              <p class="text-muted mb-0">Total Users</p>
            </div>
            <div class="stat-icon users">
              <i class="bi bi-people"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h3 class="mb-1"><?php echo $total_bookings; ?></h3>
              <p class="text-muted mb-0">Total Bookings</p>
            </div>
            <div class="stat-icon bookings">
              <i class="bi bi-journal-check"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- status booking -->
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <div class="stat-card">
          <h5 class="mb-3"><i class="bi bi-hourglass-split text-warning"></i> Booking Pending</h5>
          <h2 class="text-warning"><?php echo $pending_bookings; ?></h2>
          <p class="text-muted mb-0">Menunggu pembayaran</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="stat-card">
          <h5 class="mb-3"><i class="bi bi-check-circle text-success"></i> Booking Confirmed</h5>
          <h2 class="text-success"><?php echo $confirmed_bookings; ?></h2>
          <p class="text-muted mb-0">Sudah dikonfirmasi</p>
        </div>
      </div>
    </div>

    <!-- quick actions -->
    <div class="quick-actions">
      <h5 class="mb-4"><i class="bi bi-lightning"></i> Quick Actions</h5>
      <div class="d-flex gap-3 flex-wrap">
        <a href="trips/create.php" class="action-btn btn btn-success">
          <i class="bi bi-plus-circle"></i> Tambah Trip Baru
        </a>
        <a href="../index.php" target="_blank" class="action-btn btn btn-outline-primary">
          <i class="bi bi-eye"></i> Preview Website
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>