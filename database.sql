-- Database Rental Motor
-- Jalankan script ini di phpMyAdmin

CREATE DATABASE IF NOT EXISTS rental_motor;
USE rental_motor;

-- Tabel Motor
CREATE TABLE IF NOT EXISTS motors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_motor VARCHAR(100) NOT NULL,
    merk VARCHAR(50) NOT NULL,
    jenis ENUM('Matic', 'Manual', 'Sport') NOT NULL,
    cc INT NOT NULL,
    tahun INT NOT NULL,
    warna VARCHAR(50) NOT NULL,
    plat_nomor VARCHAR(20) NOT NULL UNIQUE,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    foto VARCHAR(255) DEFAULT 'default-motor.jpg',
    status ENUM('Tersedia', 'Disewa', 'Service') DEFAULT 'Tersedia',
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Customer
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    no_ktp VARCHAR(20) NOT NULL UNIQUE,
    no_hp VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Booking
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    motor_id INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    jumlah_hari INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    deposit DECIMAL(10,2) DEFAULT 0,
    status ENUM('Pending', 'Approved', 'Ongoing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    catatan TEXT,
    bukti_bayar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (motor_id) REFERENCES motors(id) ON DELETE CASCADE
);

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Testimoni
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    booking_id INT NOT NULL,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    komentar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Insert data admin default
INSERT INTO admins (username, password, nama_lengkap, email) VALUES 
('admin', 'admin123', 'Administrator', 'admin@rentalmotor.com');

-- Insert data motor MATIC (temporarily without external images)
INSERT INTO motors (nama_motor, merk, jenis, cc, tahun, warna, plat_nomor, harga_per_hari, deskripsi) VALUES
('Honda Vario 125', 'Honda', 'Matic', 125, 2023, 'Hitam', 'B 1234 ABC', 75000.00, 'Motor matic nyaman untuk harian'),
('Honda Vario 160', 'Honda', 'Matic', 160, 2023, 'Merah', 'B 1235 ABC', 85000.00, 'Motor matic dengan performa lebih tinggi'),
('Honda Beat Street', 'Honda', 'Matic', 110, 2022, 'Merah', 'B 2345 BCD', 65000.00, 'Motor matic sporty dan irit'),
('Honda PCX 160', 'Honda', 'Matic', 160, 2023, 'Abu-abu', 'B 0123 JKL', 120000.00, 'Motor matic premium dan mewah'),
('Honda ADV 160', 'Honda', 'Matic', 160, 2023, 'Putih', 'B 1236 ADV', 125000.00, 'Motor adventure matic modern'),
('Yamaha NMAX', 'Yamaha', 'Matic', 155, 2023, 'Putih', 'B 3456 CDE', 100000.00, 'Motor matic premium dengan fitur lengkap'),
('Yamaha NMAX Turbo', 'Yamaha', 'Matic', 155, 2024, 'Hitam', 'B 3457 TRB', 110000.00, 'Motor matic premium versi terbaru'),
('Yamaha Mio M3', 'Yamaha', 'Matic', 125, 2021, 'Biru', 'B 4567 DEF', 60000.00, 'Motor matic ekonomis'),
('Yamaha Aerox 155', 'Yamaha', 'Matic', 155, 2023, 'Kuning', 'B 4568 AER', 105000.00, 'Motor matic sporty dengan desain racing'),
('Yamaha Lexi 125', 'Yamaha', 'Matic', 125, 2022, 'Hijau', 'B 4569 LEX', 70000.00, 'Motor matic elegant dan stylish'),
('Yamaha Freego', 'Yamaha', 'Matic', 125, 2023, 'Pink', 'B 4570 FRE', 72000.00, 'Motor matic trendy untuk anak muda'),
('Suzuki Nex II', 'Suzuki', 'Matic', 115, 2022, 'Merah', 'B 5567 NEX', 58000.00, 'Motor matic irit dan praktis'),
('Suzuki Address', 'Suzuki', 'Matic', 110, 2023, 'Biru', 'B 5568 ADD', 62000.00, 'Motor matic compact dan lincah'),
('Vespa Sprint 150', 'Vespa', 'Matic', 150, 2023, 'Cream', 'B 6567 VSP', 150000.00, 'Motor matic klasik bergaya Italia'),
('Vespa Primavera 150', 'Vespa', 'Matic', 150, 2024, 'Mint', 'B 6568 PRM', 160000.00, 'Motor matic premium dengan gaya vintage');

-- Insert data motor MANUAL (temporarily without external images)
INSERT INTO motors (nama_motor, merk, jenis, cc, tahun, warna, plat_nomor, harga_per_hari, deskripsi) VALUES
('Honda Supra X 125', 'Honda', 'Manual', 125, 2022, 'Hitam', 'B 5678 EFG', 55000.00, 'Motor bebek irit dan tangguh'),
('Honda Supra GTR 150', 'Honda', 'Manual', 150, 2023, 'Merah', 'B 5679 GTR', 70000.00, 'Motor bebek sport bertenaga'),
('Honda Sonic 150R', 'Honda', 'Manual', 150, 2023, 'Biru', 'B 5680 SON', 80000.00, 'Motor bebek racing untuk harian'),
('Yamaha Jupiter Z', 'Yamaha', 'Manual', 115, 2020, 'Hijau', 'B 6789 FGH', 50000.00, 'Motor bebek klasik'),
('Yamaha Jupiter MX King 150', 'Yamaha', 'Manual', 150, 2023, 'Hitam', 'B 6790 MXK', 75000.00, 'Motor bebek sport populer'),
('Yamaha Vega Force', 'Yamaha', 'Manual', 115, 2022, 'Silver', 'B 6791 VGA', 52000.00, 'Motor bebek ekonomis untuk kerja'),
('Suzuki Satria FU 150', 'Suzuki', 'Manual', 150, 2022, 'Kuning', 'B 7789 SAT', 72000.00, 'Motor bebek sport legendaris'),
('Suzuki Smash 115', 'Suzuki', 'Manual', 115, 2021, 'Hijau', 'B 7790 SMS', 48000.00, 'Motor bebek irit bahan bakar'),
('Kawasaki Athlete', 'Kawasaki', 'Manual', 125, 2022, 'Hijau', 'B 8789 ATH', 65000.00, 'Motor bebek performa Kawasaki'),
('TVS Neo', 'TVS', 'Manual', 110, 2021, 'Merah', 'B 8790 TVS', 45000.00, 'Motor bebek ekonomis entry level');

-- Insert data motor SPORT (temporarily without external images)
INSERT INTO motors (nama_motor, merk, jenis, cc, tahun, warna, plat_nomor, harga_per_hari, deskripsi) VALUES
('Honda CBR150R', 'Honda', 'Sport', 150, 2023, 'Merah', 'B 7890 GHI', 150000.00, 'Motor sport untuk penggemar speed'),
('Honda CBR250RR', 'Honda', 'Sport', 250, 2024, 'Hitam', 'B 7891 CBR', 200000.00, 'Motor sport twin cylinder bertenaga'),
('Honda CB150R Streetfire', 'Honda', 'Sport', 150, 2023, 'Oranye', 'B 7892 STR', 140000.00, 'Motor naked bike sport'),
('Honda CB150X', 'Honda', 'Sport', 150, 2024, 'Kuning', 'B 7893 CBX', 145000.00, 'Motor adventure sport'),
('Yamaha R15', 'Yamaha', 'Sport', 155, 2023, 'Biru', 'B 8901 HIJ', 160000.00, 'Motor sport dengan desain agresif'),
('Yamaha R15M', 'Yamaha', 'Sport', 155, 2024, 'Hitam', 'B 8902 R15M', 170000.00, 'Motor sport R15 versi premium'),
('Yamaha R25', 'Yamaha', 'Sport', 250, 2024, 'Merah', 'B 8903 R25', 210000.00, 'Motor sport 250cc twin cylinder'),
('Yamaha MT-15', 'Yamaha', 'Sport', 155, 2023, 'Silver', 'B 8904 MT15', 155000.00, 'Motor naked bike agresif'),
('Yamaha Vixion R', 'Yamaha', 'Sport', 150, 2022, 'Hitam', 'B 8905 VXR', 135000.00, 'Motor sport naked klasik'),
('Suzuki GSX-R150', 'Suzuki', 'Sport', 150, 2022, 'Hitam', 'B 9012 IJK', 145000.00, 'Motor sport performa tinggi'),
('Suzuki GSX-S150', 'Suzuki', 'Sport', 150, 2023, 'Merah', 'B 9013 GSX', 142000.00, 'Motor naked sport Suzuki'),
('Kawasaki Ninja 250', 'Kawasaki', 'Sport', 250, 2023, 'Hijau', 'B 9112 NIN', 190000.00, 'Motor sport Kawasaki legendaris'),
('Kawasaki Ninja 250SL', 'Kawasaki', 'Sport', 250, 2024, 'Hitam', 'B 9113 NSL', 195000.00, 'Motor sport single cylinder'),
('Kawasaki Z250', 'Kawasaki', 'Sport', 250, 2023, 'Oranye', 'B 9114 Z250', 185000.00, 'Motor naked bike premium'),
('KTM RC 200', 'KTM', 'Sport', 200, 2023, 'Oranye', 'B 9212 KTM', 180000.00, 'Motor sport racing Austria');

-- Insert customer sample
INSERT INTO customers (nama_lengkap, no_ktp, no_hp, email, alamat) VALUES
('Budi Santoso', '3201012345670001', '081234567890', 'budi@email.com', 'Jl. Merdeka No. 123, Jakarta Selatan'),
('Siti Nurhaliza', '3201012345670002', '081234567891', 'siti@email.com', 'Jl. Sudirman No. 456, Jakarta Pusat');

-- Insert booking sample
INSERT INTO bookings (customer_id, motor_id, tanggal_mulai, tanggal_selesai, jumlah_hari, total_harga, deposit, status) VALUES
(1, 1, '2026-11-25', '2026-11-27', 2, 150000.00, 50000.00, 'Approved'),
(2, 3, '2026-11-26', '2026-11-28', 2, 200000.00, 100000.00, 'Pending');
