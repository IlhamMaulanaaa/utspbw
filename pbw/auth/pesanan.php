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

//proses pembatalan pesanan
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
  $booking_id = (int) $_GET['cancel'];

  //update status menjadi cancelled
  $sql = "UPDATE bookings SET status = 'cancelled' 
            WHERE id = $booking_id AND user_id = $user_id AND status = 'pending'";
  mysqli_query($conn, $sql);

  header('Location: pesanan.php');
  exit();
}

//ambil data pesanan dari database
$sql = "SELECT b.*, t.title as nama_trip, t.image_url as gambar_trip, t.duration as durasi_trip
        FROM bookings b 
        JOIN trips t ON b.trip_id = t.id 
        WHERE b.user_id = $user_id
        ORDER BY b.created_at DESC";

$result = mysqli_query($conn, $sql);
$pesanan = [];
while ($row = mysqli_fetch_assoc($result)) {
  $pesanan[] = $row;
}

// fungsi untuk menampilkan status
function getStatusInfo($status)
{
  switch ($status) {
    case 'pending':
      return ['class' => 'warning', 'text' => 'Menunggu Pembayaran'];
    case 'confirmed':
      return ['class' => 'success', 'text' => 'Dikonfirmasi'];
    case 'completed':
      return ['class' => 'secondary', 'text' => 'Selesai'];
    case 'cancelled':
      return ['class' => 'danger', 'text' => 'Dibatalkan'];
    default:
      return ['class' => 'warning', 'text' => 'Pending'];
  }
}

//cek pesan sukses dari booking
$pesan_sukses = '';
if (isset($_SESSION['booking_success'])) {
  $pesan_sukses = $_SESSION['booking_success'];
  unset($_SESSION['booking_success']);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya - GaMount</title>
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

    .container-pesanan {
      max-width: 800px;
      margin: 30px auto;
      padding: 0 15px;
    }

    .card-pesanan {
      background: white;
      border-radius: 15px;
      margin-bottom: 20px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .card-header-pesanan {
      background: #f8f9fa;
      padding: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .card-body-pesanan {
      padding: 20px;
      display: flex;
      gap: 20px;
    }

    .gambar-trip {
      width: 150px;
      height: 100px;
      object-fit: cover;
      border-radius: 10px;
    }

    .card-footer-pesanan {
      background: #f8f9fa;
      padding: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }



    .empty-state {
      text-align: center;
      padding: 60px;
      background: white;
      border-radius: 15px;
    }

    @media (max-width: 768px) {
      .card-body-pesanan {
        flex-direction: column;
      }

      .gambar-trip {
        width: 100%;
        height: 150px;
      }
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
        <a href="profile.php" class="nav-link"><i class="bi bi-person"></i> Profil</a>
        <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </nav>

  <div class="container-pesanan">
    <!-- pesan sukses -->
    <?php if ($pesan_sukses): ?>
      <div class="alert alert-success">
        <i class="bi bi-check-circle"></i> <?php echo $pesan_sukses; ?>
      </div>
    <?php endif; ?>

    <h2 class="mb-4"><i class="bi bi-journal-text"></i> Pesanan Saya</h2>



    <?php if (empty($pesanan)): ?>
      <!-- jika tidak ada pesanan -->
      <div class="empty-state">
        <i class="bi bi-journal-x" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3">Belum Ada Pesanan</h4>
        <p class="text-muted">Ayo mulai petualangan Anda!</p>
        <a href="../index.php#trips" class="btn btn-success">Lihat Trip</a>
      </div>
    <?php else: ?>
      <!-- daftar pesanan -->
      <?php foreach ($pesanan as $order):
        $status = getStatusInfo($order['status']);
        $order_id = 'ORD-' . str_pad($order['id'], 6, '0', STR_PAD_LEFT);
        ?>
        <div class="card-pesanan">
          <!-- header: order id dan status -->
          <div class="card-header-pesanan">
            <strong><?php echo $order_id; ?></strong>
            <span class="badge bg-<?php echo $status['class']; ?>">
              <?php echo $status['text']; ?>
            </span>
          </div>

          <!-- body: detail pesanan -->
          <div class="card-body-pesanan">
            <img src="<?php echo htmlspecialchars($order['gambar_trip']); ?>" class="gambar-trip" alt="">
            <div>
              <h5><?php echo htmlspecialchars($order['nama_trip']); ?></h5>
              <p class="mb-1">
                <i class="bi bi-calendar3"></i> <?php echo date('d M Y', strtotime($order['booking_date'])); ?>
              </p>
              <p class="mb-1">
                <i class="bi bi-people"></i> <?php echo $order['participants']; ?> Peserta
              </p>
              <p class="mb-0">
                <i class="bi bi-clock"></i> <?php echo htmlspecialchars($order['durasi_trip']); ?>
              </p>
            </div>
          </div>

          <!-- footer: total dan tombol aksi -->
          <div class="card-footer-pesanan">
            <strong class="text-success" style="font-size: 1.2rem;">
              Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?>
            </strong>
            <div class="d-flex gap-2">
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>