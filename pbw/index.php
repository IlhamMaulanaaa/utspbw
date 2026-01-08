<?php

require_once 'config/database.php';

// cek apakah user sudah login
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';

// cek pesan sukses booking
$bookingSuccess = '';
if (isset($_SESSION['booking_success'])) {
  $bookingSuccess = $_SESSION['booking_success'];
  unset($_SESSION['booking_success']);
}

// query data trip
$sql = "SELECT * FROM trips WHERE is_active = 1 ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
$trips = [];
while ($row = mysqli_fetch_assoc($result)) {
  $trips[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GoMount</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link
    href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;600;700&family=Poppins:wght@400;500&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'EB Garamond', serif;
      color: #fff;
    }

    .navbar-glass {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }

    .navbar .menu-text {
      font-size: 0.8rem;
      color: white;
    }

    .navbar-brand {
      color: white;
      text-align: center;
    }

    .navbar-brand span {
      display: block;
      font-size: 0.9rem;
    }

    .navbar a,
    .navbar span {
      color: white;
    }

    .book-btn {
      color: #0C5C40 !important;
      background-color: white;
      border-radius: 50px;
      padding: 6px 18px;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }

    .book-btn:hover {
      background-color: green;
      color: white !important;
    }

    /* dropdown menu di icon hamburger menu */
    .dropdown-menu {
      position: absolute;
      top: 100%;
      /* muncul tepat di bawah tombol */
      left: 0;
      background-color: #0C5C40;
      color: white;
      display: none;
      /* awalnya disembunyikan */
      min-width: 150px;
      border-radius: 8px;
      z-index: 1000;
    }

    .dropdown-menu li {
      padding: 10px;
    }

    .dropdown-menu li a {
      color: white;
      text-decoration: none;
      display: block;
    }

    .dropdown-menu li a:hover {
      background-color: #ffffff;
      border-radius: 5px;
    }

    /* User dropdown */
    .user-dropdown {
      position: relative;
    }

    .user-dropdown .dropdown-menu {
      right: 0;
      left: auto;
      min-width: 180px;
    }

    .user-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      color: white;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50px;
      padding: 6px 15px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .user-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      color: white;
    }

    .user-btn i {
      font-size: 1.2rem;
    }

    /* hero */
    .hero {
      position: relative;
      height: 40vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }

    .hero-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -2;
    }

    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.4);
      z-index: -1;
    }

    .hero h1 {
      font-size: 2rem;
      z-index: 1;
      padding: 15px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    /* popup detail join trip */
    .modal.modal-slide-up .modal-dialog {
      transform: translateY(100%);
      transition: transform 0.4s ease;
    }

    .modal.fade.show .modal-dialog {
      transform: translateY(0);
    }

    .height-img {
      width: 300px;
      height: 250px;
    }

    .trip-container {
      position: relative;
      overflow: hidden;
    }

    .trip-cards {
      scroll-behavior: smooth;
    }

    .card {
      width: 540px;
    }

    .flip-card {
      background-color: transparent;
      width: 250px;
      height: 250px;
      perspective: 1000px;
    }

    .flip-card-inner {
      position: relative;
      width: 100%;
      height: 100%;
      text-align: center;
      transition: transform 0.6s;
      transform-style: preserve-3d;
      cursor: pointer;
    }

    .flip-card:hover .flip-card-inner {
      transform: rotateY(180deg);
    }

    .flip-card-front,
    .flip-card-back {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 10px;
      overflow: hidden;
    }

    /* Front: image */
    .flip-card-front img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      /* crop otomatis */
      display: block;
    }

    /* Back: text */
    .flip-card-back {
      background-color: #0C5C40;
      color: white;
      transform: rotateY(180deg);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 15px;
    }

    .flip-card-back h5 {
      margin-bottom: 10px;
      font-weight: 700;
    }

    .flip-card-back p {
      font-size: 0.9rem;
    }

    /* Feature Cards */
    .feature-card {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .feature-card:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .feature-icon {
      width: 80px;
      height: 80px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      transition: all 0.3s ease;
    }

    .feature-card:hover .feature-icon {
      background: rgba(255, 255, 255, 0.2);
      transform: scale(1.1);
    }

    /* FAQ Accordion */
    .accordion-button:not(.collapsed) {
      background-color: #0C5C40 !important;
      color: white !important;
      box-shadow: none;
    }

    .accordion-button:focus {
      box-shadow: none;
      border-color: transparent;
    }

    .accordion-button::after {
      filter: brightness(0) saturate(100%) invert(28%) sepia(52%) saturate(556%) hue-rotate(111deg) brightness(94%) contrast(92%);
    }

    .accordion-button:not(.collapsed)::after {
      filter: brightness(0) invert(1);
    }

    /* Footer Styles */
    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      color: #888;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .footer-links a:hover {
      color: #0C5C40;
      padding-left: 5px;
    }

    .footer-contact li {
      margin-bottom: 12px;
      color: #888;
      font-size: 0.9rem;
    }

    .social-icon {
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #888;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .social-icon:hover {
      background: #0C5C40;
      color: white;
      transform: translateY(-3px);
    }

    /* Smooth scroll */
    html {
      scroll-behavior: smooth;
    }

    /* ===== RESPONSIVE TABLET (768px - 1024px) ===== */
    @media (max-width: 1024px) and (min-width: 768px) {
      .navbar-brand div {
        font-size: 1.2rem !important;
      }

      .navbar-brand span {
        font-size: 0.8rem;
      }

      .hero h1 {
        font-size: 1.8rem;
        padding: 10px;
      }

      .card {
        width: 100%;
        min-width: 280px;
      }

      .height-img {
        width: 200px;
        height: 180px;
      }

      .card-title {
        font-size: 1.5rem !important;
      }

      .card-text {
        font-size: 11px !important;
      }

      .flip-card {
        width: 200px;
        height: 200px;
      }

      .feature-card {
        padding: 20px !important;
      }

      .feature-icon {
        width: 60px;
        height: 60px;
      }

      .feature-icon i {
        font-size: 1.8rem !important;
      }
    }

    /* ===== RESPONSIVE MOBILE (<768px) ===== */
    @media (max-width: 767px) {
      .navbar-brand div {
        font-size: 1rem !important;
      }

      .navbar-brand span {
        font-size: 0.7rem;
      }

      .menu-text {
        display: none;
      }

      .book-btn {
        padding: 5px 12px;
        font-size: 0.8rem;
      }

      .user-btn {
        padding: 5px 10px;
        font-size: 0.8rem;
      }

      .user-btn span {
        display: none;
      }

      .hero h1 {
        font-size: 1.4rem;
        padding: 8px;
      }

      .card {
        width: 100%;
        min-width: 100%;
      }

      .card .row {
        flex-direction: column;
      }

      .card .col-4,
      .card .col-8 {
        width: 100%;
      }

      .height-img {
        width: 100%;
        height: 150px;
        border-radius: 8px 8px 0 0 !important;
      }

      .card-title {
        font-size: 1.3rem !important;
      }

      .trip-container {
        flex-direction: column;
      }

      .trip-cards {
        flex-direction: column;
        gap: 15px !important;
      }

      #prevTrip,
      #nextTrip {
        display: none;
      }

      .flip-card {
        width: 150px;
        height: 150px;
      }

      .flip-card-back h5 {
        font-size: 0.9rem;
      }

      .flip-card-back p {
        font-size: 0.75rem;
      }

      .feature-card {
        padding: 15px !important;
      }

      .feature-card h5 {
        font-size: 1rem;
      }

      .feature-card p {
        font-size: 0.85rem;
      }

      .feature-icon {
        width: 50px;
        height: 50px;
      }

      .feature-icon i {
        font-size: 1.5rem !important;
      }

      .accordion-button {
        font-size: 0.9rem;
        padding: 12px 15px;
      }

      footer .row>div {
        text-align: center;
      }

      footer .d-flex.gap-3 {
        justify-content: center;
      }

      footer h6 {
        margin-top: 20px;
      }
    }
  </style>
</head>

<body>
  <!-- alert sukses booking -->
  <?php if ($bookingSuccess): ?>
    <script>alert('<?php echo $bookingSuccess; ?>');</script>
  <?php endif; ?>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg navbar-glass fixed-top py-3">
    <div class="container d-flex justify-content-between align-items-center">

      <div class="d-flex align-items-center position-relative">
        <button id="menuBtn" class="btn text-white border-0">
          <i class="bi bi-list display-6"></i>
        </button>
        <span class="ms-2 menu-text">MENU</span>

        <!-- Dropdown Menu -->
        <ul id="dropdownMenu" class="dropdown-menu list-unstyled p-2 shadow rounded">
          <li><a href="#trips" class="dropdown-item">Trips</a></li>
          <li><a href="#gallery" class="dropdown-item">Gallery</a></li>
          <li><a href="https://wa.me/6282328753061" class="dropdown-item">Kontak Kami</a></li>
        </ul>
      </div>

      <!-- Center: Logo -->
      <a class="navbar-brand mx-auto text-white fw-bold" href="#">
        <div class="fw-bold" style="font-size: 1.4rem;">GaMount</div>
        <span>Mountain Trip</span>
      </a>

      <!-- Right: Login/User Menu -->
      <div class="d-flex align-items-center gap-2">
        <?php if ($isLoggedIn): ?>
          <!-- User is logged in -->
          <div class="user-dropdown">
            <a href="#" class="user-btn" id="userBtn">
              <i class="bi bi-person-circle"></i>
              <span><?php echo htmlspecialchars($userName); ?></span>
            </a>
            <ul id="userDropdownMenu" class="dropdown-menu list-unstyled p-2 shadow rounded">
              <li><a href="auth/profile.php" class="dropdown-item"><i class="bi bi-person"></i> Profil</a></li>
              <li><a href="auth/pesanan.php" class="dropdown-item"><i class="bi bi-journal"></i> Pesanan Saya</a></li>
              <li>
                <hr class="dropdown-divider" style="border-color: rgba(255,255,255,0.2);">
              </li>
              <li><a href="auth/logout.php" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <!-- User is not logged in -->
          <a href="auth/login.php" class="book-btn text-decoration-none">LOGIN</a>
        <?php endif; ?>

      </div>

    </div>
  </nav>

  <!-- ===== HERO SECTION ===== -->
  <section class="hero">
    <!-- Gambar Hero Statis -->
    <img src="https://i.pinimg.com/1200x/39/88/cd/3988cdeca4f5939ca14eec43661396c1.jpg" alt="Mountain Hero"
      class="hero-image">
    <div class="hero-overlay"></div>
    <h1>Discover the magic of Mountain</h1>
  </section>
  <!-- section join trip -->
  <section id="trips" class="py-5" style="background-color: #E3ECE4;">
    <div class="container text-center">
      <h2 class="fw-bold mb-3" style="font-family: 'EB Garamond', serif; color:#0C5C40;">Special Open Trip</h2>
      <p class="mb-5" style="max-width:600px; margin:auto; color:#0C5C40;">
        Rasakan petualangan mendaki yang berkesan tanpa repot logistik. Kami siapkan semuanya agar kamu tinggal
        menikmati alam.
      </p>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <button class="btn btn-outline-success" id="prevTrip">←</button>
        <button class="btn btn-outline-success" id="nextTrip">→</button>
      </div>

      <div class="trip-container d-flex overflow-hidden">
        <div class="trip-cards d-flex gap-3">

          <?php if (empty($trips)): ?>
            <p class="text-muted">Belum ada trip tersedia.</p>
          <?php else: ?>
            <?php foreach ($trips as $trip): ?>
              <!-- Card Trip dari Database -->
              <div class="card mb-3 p-0" style="min-width: 300px;">
                <div class="row g-0">
                  <div class="col-4">
                    <img src="<?php echo htmlspecialchars($trip['image_url']); ?>"
                      class="height-img img-fluid rounded-start" alt="<?php echo htmlspecialchars($trip['title']); ?>">
                  </div>
                  <div class="col-8">
                    <div class="card-body text-start">
                      <h5 class="card-title fs-2 fw-bold"><?php echo htmlspecialchars($trip['title']); ?></h5>
                      <p class="card-text" style="font-size: 12px;">
                        <?php echo htmlspecialchars(substr($trip['description'], 0, 100)); ?>...
                      </p>
                      <p class="card-text"><small class="text-body-secondary">Rp
                          <?php echo number_format($trip['price'], 0, ',', '.'); ?>/pax •
                          <?php echo htmlspecialchars($trip['duration']); ?></small></p>
                      <button class="btn btn-outline-success rounded-pill px-2 py-1 btn-join-trip"
                        data-trip-id="<?php echo $trip['id']; ?>"
                        data-trip-name="<?php echo htmlspecialchars($trip['title']); ?>"
                        data-trip-price="<?php echo $trip['price']; ?>"
                        data-trip-duration="<?php echo htmlspecialchars($trip['duration']); ?>"
                        data-trip-desc="<?php echo htmlspecialchars($trip['description']); ?>"
                        data-trip-image="<?php echo htmlspecialchars($trip['image_url']); ?>" data-bs-toggle="modal"
                        data-bs-target="#tripDetail">Join Trip →</button>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </section>

  <!-- Modal Detail Trip -->
  <div class="modal fade" id="tripDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="tripDetailLabel">
            <span id="modalTripName">Trip Name</span>
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-dark">
          <img id="modalTripImage" src="" alt="Trip" class="img-fluid mb-3"
            style="width: 100%; height: 180px; object-fit: cover;">
          <p id="modalTripDesc"></p>
          <p><b>Durasi:</b> <span id="modalTripDuration"></span></p>
          <p><b>Harga:</b> <span id="modalTripPriceDisplay"></span>/pax</p>

          <?php if ($isLoggedIn): ?>
            <hr>
            <form action="book_trip.php" method="POST" id="bookingForm">
              <input type="hidden" name="trip_id" id="formTripId">
              <div class="mb-3">
                <label for="booking_date" class="form-label">Tanggal Berangkat</label>
                <input type="date" class="form-control" id="booking_date" name="booking_date"
                  min="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" required>
              </div>
              <div class="mb-3">
                <label for="participants" class="form-label">Jumlah Peserta</label>
                <input type="number" class="form-control" id="participants" name="participants" value="1" min="1" max="20"
                  required>
              </div>
              <div class="mb-3">
                <label class="form-label">Total Harga</label>
                <div class="fw-bold text-success" id="totalPrice">Rp 0</div>
              </div>
            </form>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <?php if ($isLoggedIn): ?>
            <button type="submit" form="bookingForm" class="btn btn-success">Pesan Sekarang</button>
          <?php else: ?>
            <a href="auth/login.php" class="btn btn-success">Login untuk Pesan</a>
          <?php endif; ?>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== gallery dan testimoni ===== -->
  <div id="gallery" class="container my-5">
    <h2 class="text-center mb-4 text-success-emphasis">Gallery dan Testimoni</h2>

    <!-- Baris 1 -->
    <div class="row g-4 justify-content-center mb-4">
      <!-- Card 1 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/736x/80/51/f5/8051f596273f1e8ef0955350da044deb.jpg" alt="Ranu Kumbolo">
            </div>
            <div class="flip-card-back">
              <h5>Ilham Maulana</h5>
              <p>"Pengalaman mendaki yang luar biasa! Semua disiapkan dengan profesional dan nyaman."</p>
              <span class="date">18 Agustus 2025</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/1200x/78/52/aa/7852aaa8ad262d8ed41edc1d4645b255.jpg" alt="Merbabu">
            </div>
            <div class="flip-card-back">
              <h5>Susi Santoso</h5>
              <p>"Pemandangan gunung Merbabu tak terlupakan. Timnya ramah dan aman."</p>
              <span class="date">22 Agustus 2024</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/1200x/5c/b3/9e/5cb39ed7e8bf3e4d1879db292e191cf4.jpg" alt="Ranu Kumbolo">
            </div>
            <div class="flip-card-back">
              <h5>Budi Hartono</h5>
              <p>"Pendakian sangat menyenangkan, aman dan nyaman."</p>
              <span class="date">25 Mei 2025</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/1200x/eb/ec/3e/ebec3e000638909287bf82ff4590ba07.jpg" alt="Merbabu">
            </div>
            <div class="flip-card-back">
              <h5>Ani Lestari</h5>
              <p>"Pemandangan gunung yang indah, tim profesional."</p>
              <span class="date">10 Januari 2025</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Baris 2 -->
    <div class="row g-4 justify-content-center">
      <!-- Card 5 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/1200x/f4/69/dc/f469dcca4bcd969994a7cf1a25feb943.jpg" alt="Lawu">
            </div>
            <div class="flip-card-back">
              <h5>Rina Dewi</h5>
              <p>"Sunrise di Gunung Lawu luar biasa. Sangat direkomendasikan!"</p>
              <span class="date">14 April 2025</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/736x/8e/03/a9/8e03a90a958389109b9eadd550fb40a4.jpg" alt="Semeru">
            </div>
            <div class="flip-card-back">
              <h5>Agus Santoso</h5>
              <p>"Pendakian ke Semeru lancar dan aman. Tim profesional."</p>
              <span class="date">21 Juli 2025</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 7 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/1200x/70/ac/5d/70ac5d93fbd097e593c245ea5a19c3ac.jpg" alt="Bromo">
            </div>
            <div class="flip-card-back">
              <h5>Rafi Putra</h5>
              <p>"Sunset di Bromo menakjubkan. Pengalaman tak terlupakan."</p>
              <span class="date">30 Juni 2025</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 8 -->
      <div class="col-6 col-md-3">
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <img src="https://i.pinimg.com/736x/31/14/6c/31146ca5bccb4341d1c46692630077fa.jpg" alt="Rinjani">
            </div>
            <div class="flip-card-back">
              <h5>Dewi Anggraini</h5>
              <p>"Pendakian Rinjani luar biasa. Fasilitas lengkap dan nyaman."</p>
              <span class="date">29 Oktober 2025</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== WHY CHOOSE US ===== -->
  <section id="why-us" class="py-5" style="background-color: #0C5C40;">
    <div class="container">
      <h2 class="text-center text-white fw-bold mb-3" style="font-family: 'EB Garamond', serif;">
        Kenapa Memilih GaMount?
      </h2>
      <p class="text-center text-white-50 mb-5" style="max-width: 600px; margin: auto;">
        Kami berkomitmen memberikan pengalaman mendaki terbaik dengan keamanan dan kenyamanan sebagai prioritas utama.
      </p>

      <div class="row g-4">
        <!-- Feature 1 -->
        <div class="col-md-4">
          <div class="feature-card text-center p-4 h-100">
            <div class="feature-icon mb-3">
              <i class="bi bi-shield-check display-4 text-white"></i>
            </div>
            <h5 class="text-white fw-bold">Keamanan Terjamin</h5>
            <p class="text-white-50">Tim profesional dengan peralatan standar keselamatan dan asuransi pendakian.</p>
          </div>
        </div>
        <!-- Feature 2 -->
        <div class="col-md-4">
          <div class="feature-card text-center p-4 h-100">
            <div class="feature-icon mb-3">
              <i class="bi bi-people-fill display-4 text-white"></i>
            </div>
            <h5 class="text-white fw-bold">Guide Berpengalaman</h5>
            <p class="text-white-50">Pemandu lokal berpengalaman yang paham jalur pendakian.</p>
          </div>
        </div>
        <!-- Feature 3 -->
        <div class="col-md-4">
          <div class="feature-card text-center p-4 h-100">
            <div class="feature-icon mb-3">
              <i class="bi bi-box-seam display-4 text-white"></i>
            </div>
            <h5 class="text-white fw-bold">Peralatan Lengkap</h5>
            <p class="text-white-50">Tenda, sleeping bag, matras, dan perlengkapan lengkap tersedia.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FAQ SECTION ===== -->
  <section id="faq" class="py-5" style="background-color: #E3ECE4;">
    <div class="container">
      <h2 class="text-center fw-bold mb-3" style="font-family: 'EB Garamond', serif; color: #0C5C40;">
        Pertanyaan yang Sering Diajukan
      </h2>
      <p class="text-center mb-5" style="max-width: 600px; margin: auto; color: #0C5C40;">
        Temukan jawaban untuk pertanyaan umum tentang layanan open trip kami.
      </p>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="accordion" id="faqAccordion">
            <!-- FAQ 1 -->
            <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq1" style="background-color: #fff; color: #0C5C40;">
                  <i class="bi bi-question-circle me-2"></i>Apa saja yang perlu saya bawa untuk pendakian?
                </button>
              </h2>
              <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body" style="background-color: #fff; color: #0C5C40;">
                  Anda perlu membawa pakaian hangat, jaket tahan angin/hujan, sepatu gunung, headlamp/senter, botol
                  minum,
                  dan obat-obatan pribadi. Untuk peralatan camping seperti tenda, sleeping bag, dan matras sudah kami
                  sediakan.
                </div>
              </div>
            </div>
            <!-- FAQ 2 -->
            <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq2" style="background-color: #fff; color: #0C5C40;">
                  <i class="bi bi-question-circle me-2"></i>Berapa minimal peserta untuk open trip?
                </button>
              </h2>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body" style="background-color: #fff; color: #0C5C40;">
                  Open trip kami berangkat dengan minimal 5 peserta. Jika kuota belum terpenuhi, kami akan menghubungi
                  Anda
                  untuk penjadwalan ulang atau pengembalian dana penuh.
                </div>
              </div>
            </div>
            <!-- FAQ 3 -->
            <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq3" style="background-color: #fff; color: #0C5C40;">
                  <i class="bi bi-question-circle me-2"></i>Apakah pemula bisa ikut pendakian?
                </button>
              </h2>
              <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body" style="background-color: #fff; color: #0C5C40;">
                  Tentu! Kami menyediakan trip untuk berbagai level, termasuk pemula. Tim guide kami akan membantu dan
                  memastikan pace pendakian sesuai dengan kemampuan peserta. Kami juga menyediakan briefing sebelum
                  pendakian.
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CALL TO ACTION ===== -->
  <section class="py-5 position-relative overflow-hidden"
    style="background: linear-gradient(135deg, #0C5C40 0%, #0a4a34 100%);">
    <div class="container text-center position-relative" style="z-index: 1;">
      <h2 class="text-white fw-bold mb-3" style="font-family: 'EB Garamond', serif; font-size: 2.5rem;">
        Siap Untuk Petualangan Berikutnya?
      </h2>
      <p class="text-white-50 mb-4" style="max-width: 500px; margin: auto;">
        Bergabunglah dengan ribuan pendaki yang sudah mempercayakan petualangan mereka bersama GaMount.
      </p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="#trips" class="btn btn-light btn-lg rounded-pill px-4 fw-bold" style="color: #0C5C40;">
          <i class="bi bi-compass me-2"></i>Lihat Trip
        </a>
        <a href="https://wa.me/6282328753061" class="btn btn-outline-light btn-lg rounded-pill px-4">
          <i class="bi bi-whatsapp me-2"></i>Hubungi Kami
        </a>
      </div>
    </div>

  </section>

  <!-- ===== FOOTER ===== -->
  <footer class="py-5" style="background-color: #1a1a1a; color: #fff;">
    <div class="container">
      <!-- footer simple -->
      <div class="text-center">
        <h4 class="fw-bold mb-2" style="font-family: 'EB Garamond', serif;">GaMount</h4>
        <span style="color: #888;">Mountain Trip</span>

        <div class="d-flex gap-3 justify-content-center mt-3 mb-3">
          <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-whatsapp"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-envelope"></i></a>
        </div>

        <p class="mb-0" style="color: #888; font-size: 0.85rem;">
          © 2025 GaMount Mountain Trip. All rights reserved.
        </p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const menuBtn = document.getElementById('menuBtn');
    const dropdownMenu = document.getElementById('dropdownMenu');

    menuBtn.addEventListener('click', (e) => {
      e.stopPropagation(); // supaya klik tombol tidak menutup langsung
      dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
      // Close user dropdown if open
      if (document.getElementById('userDropdownMenu')) {
        document.getElementById('userDropdownMenu').style.display = 'none';
      }
    });

    // User dropdown toggle
    const userBtn = document.getElementById('userBtn');
    const userDropdownMenu = document.getElementById('userDropdownMenu');

    if (userBtn && userDropdownMenu) {
      userBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        userDropdownMenu.style.display = userDropdownMenu.style.display === 'block' ? 'none' : 'block';
        // Close main menu if open
        dropdownMenu.style.display = 'none';
      });
    }

    // klik di luar menu → tutup dropdown
    document.addEventListener('click', () => {
      dropdownMenu.style.display = 'none';
      if (userDropdownMenu) {
        userDropdownMenu.style.display = 'none';
      }
    });

    const tripContainer = document.querySelector('.trip-container');
    const btnNext = document.getElementById('nextTrip');
    const btnPrev = document.getElementById('prevTrip');

    btnNext.addEventListener('click', () => {
      tripContainer.scrollBy({ left: 560, behavior: 'smooth' });
    });

    btnPrev.addEventListener('click', () => {
      tripContainer.scrollBy({ left: -560, behavior: 'smooth' });
    });

    // ===== Dynamic Modal for Trip Booking =====
    let currentTripPrice = 0;

    document.querySelectorAll('.btn-join-trip').forEach(btn => {
      btn.addEventListener('click', function () {
        const tripId = this.dataset.tripId;
        const tripName = this.dataset.tripName;
        const tripPrice = parseInt(this.dataset.tripPrice);
        const tripDuration = this.dataset.tripDuration;
        const tripDesc = this.dataset.tripDesc;
        const tripImage = this.dataset.tripImage;

        currentTripPrice = tripPrice;

        // Fill modal content
        document.getElementById('modalTripName').textContent = tripName;
        document.getElementById('modalTripImage').src = tripImage;
        document.getElementById('modalTripDesc').textContent = tripDesc;
        document.getElementById('modalTripDuration').textContent = tripDuration;
        document.getElementById('modalTripPriceDisplay').textContent = 'Rp ' + tripPrice.toLocaleString('id-ID');

        // Fill form
        const formTripId = document.getElementById('formTripId');
        if (formTripId) {
          formTripId.value = tripId;
          updateTotalPrice();
        }
      });
    });

    // Update total price when participants change
    const participantsInput = document.getElementById('participants');
    if (participantsInput) {
      participantsInput.addEventListener('input', updateTotalPrice);
    }

    function updateTotalPrice() {
      const participants = parseInt(document.getElementById('participants').value) || 1;
      const total = currentTripPrice * participants;
      document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

  </script>

</body>

</html>