-- ============================================
-- DATABASE GaMount - Website Trip Pendakian
-- ============================================
-- 
-- Cara menggunakan:
-- 1. Buka phpMyAdmin di http://localhost/phpmyadmin
-- 2. Buat database baru dengan nama "pbw"
-- 3. Klik database "pbw"
-- 4. Klik tab "SQL"
-- 5. Copy-paste semua kode ini dan klik "Go"
-- ============================================


-- ============================================
-- TABEL 1: users (Data User/Pengguna)
-- ============================================
-- Menyimpan data user yang mendaftar di website
-- Digunakan untuk: Login dan Register

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,     -- ID unik user (otomatis bertambah)
    name VARCHAR(100) NOT NULL,            -- Nama lengkap
    email VARCHAR(100) NOT NULL UNIQUE,    -- Email (harus unik, tidak boleh sama)
    password VARCHAR(255) NOT NULL,        -- Password (terenkripsi)
    phone VARCHAR(20) DEFAULT NULL,        -- No. telepon (opsional)
    address VARCHAR(255) DEFAULT NULL,     -- Alamat (opsional)
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP  -- Tanggal daftar
);


-- ============================================
-- TABEL 2: trips (Data Trip/Paket Pendakian)
-- ============================================
-- Menyimpan daftar trip yang tersedia
-- Digunakan untuk: Menampilkan pilihan trip di landing page

CREATE TABLE IF NOT EXISTS trips (
    id INT AUTO_INCREMENT PRIMARY KEY,     -- ID unik trip
    title VARCHAR(200) NOT NULL,           -- Nama trip (misal: "Ranu Kumbolo")
    description TEXT,                      -- Deskripsi trip
    price DECIMAL(12, 2) NOT NULL,         -- Harga trip
    duration VARCHAR(50),                  -- Durasi (misal: "2 Hari 1 Malam")
    image_url VARCHAR(255),                -- URL gambar trip
    is_active TINYINT(1) DEFAULT 1,        -- Status aktif (1=aktif, 0=nonaktif)
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);


-- ============================================
-- TABEL 3: bookings (Data Pemesanan)
-- ============================================
-- Menyimpan data booking/pemesanan dari user
-- Menghubungkan tabel users dan trips

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,     -- ID unik booking
    user_id INT NOT NULL,                  -- ID user yang memesan (dari tabel users)
    trip_id INT NOT NULL,                  -- ID trip yang dipesan (dari tabel trips)
    booking_date DATE NOT NULL,            -- Tanggal keberangkatan
    participants INT DEFAULT 1,            -- Jumlah peserta
    total_price DECIMAL(12, 2) NOT NULL,   -- Total harga
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    -- Status: pending (menunggu bayar), confirmed (sudah bayar), 
    --         cancelled (dibatalkan), completed (selesai)
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    -- Relasi ke tabel lain (Foreign Key)
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
);


-- ============================================
-- DATA CONTOH: Daftar Trip
-- ============================================
-- Insert beberapa trip untuk testing

INSERT INTO trips (title, description, price, duration, image_url, is_active) VALUES
('Ranu Kumbolo', 
 'Nikmati keindahan danau legendaris di jalur pendakian Semeru. Pendakian santai dan aman bersama tim profesional.', 
 699000, 
 '3 Hari 2 Malam', 
 'https://i.pinimg.com/736x/a0/d4/5f/a0d45fb1317e30fd195eaedb823a5caf.jpg', 
 1),

('Gunung Merbabu', 
 'Rasakan sensasi mendaki gunung dengan pemandangan savana yang memukau. Petualangan seru bersama tim profesional.', 
 550000, 
 '2 Hari 1 Malam', 
 'https://i.pinimg.com/originals/ae/c7/26/aec7263b6846560117b823188f32e184.jpg', 
 1),

('Gunung Lawu', 
 'Nikmati perjalanan mendaki dengan pemandangan sunrise yang indah. Aman dan nyaman untuk semua pendaki.', 
 450000, 
 '2 Hari 1 Malam', 
 'https://i.pinimg.com/1200x/be/44/34/be4434e7df5a1364a57640fdd46b9a0e.jpg', 
 1);


-- ============================================
-- SELESAI!
-- ============================================
-- Sekarang database sudah siap digunakan
-- Tabel yang dibuat:
-- 1. users - untuk login/register
-- 2. trips - daftar trip
-- 3. bookings - data pemesanan
-- ============================================

