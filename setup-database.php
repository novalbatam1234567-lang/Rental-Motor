<?php
// Setup Database Script

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'rental_motor';

// Create connection
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully<br>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db($dbname);

// Create motors table
$sql = "CREATE TABLE IF NOT EXISTS motors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_motor VARCHAR(100) NOT NULL,
    merk VARCHAR(50) NOT NULL,
    jenis ENUM('Matic', 'Manual', 'Sport') NOT NULL,
    cc INT NOT NULL,
    tahun INT NOT NULL,
    warna VARCHAR(50) NOT NULL,
    plat_nomor VARCHAR(20) NOT NULL UNIQUE,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    status ENUM('Tersedia', 'Disewa', 'Service') DEFAULT 'Tersedia',
    deskripsi TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "Table 'motors' created successfully or already exists<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create customers table
$sql = "CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    no_ktp VARCHAR(20) NOT NULL UNIQUE,
    no_hp VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "Table 'customers' created successfully or already exists<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create bookings table
$sql = "CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    motor_id INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    jumlah_hari INT NOT NULL,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    metode_pembayaran VARCHAR(50),
    catatan TEXT,
    status ENUM('Pending', 'Approved', 'Ongoing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (motor_id) REFERENCES motors(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "Table 'bookings' created successfully or already exists<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Check if motors table is empty
$result = $conn->query("SELECT COUNT(*) as count FROM motors");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    echo "<br>Inserting sample motor data...<br>";
    
    // Insert sample motors
    $motors = [
        ['Honda PCX 160', 'Honda', 'Matic', 160, 2023, 'Hitam', 'B 1234 ABC', 100000, 'Tersedia', 'Motor matic premium dengan fitur lengkap dan nyaman untuk perjalanan jauh', 'https://images.unsplash.com/photo-1558981359-219d6364c9c8?w=500'],
        ['Yamaha NMAX', 'Yamaha', 'Matic', 155, 2023, 'Putih', 'B 5678 DEF', 90000, 'Tersedia', 'Motor matic sporty dengan performa tangguh dan desain modern', 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=500'],
        ['Honda Vario 160', 'Honda', 'Matic', 160, 2024, 'Merah', 'B 9012 GHI', 95000, 'Tersedia', 'Vario terbaru dengan teknologi terkini dan efisiensi bahan bakar optimal', 'https://images.unsplash.com/photo-1609630875171-b1321377ee65?w=500'],
        ['Yamaha Aerox', 'Yamaha', 'Matic', 155, 2023, 'Biru', 'B 3456 JKL', 95000, 'Tersedia', 'Motor sporty dengan akselerasi responsif dan tampilan agresif', 'https://images.unsplash.com/photo-1590367858943-c321b2b90ad6?w=500'],
        ['Honda Beat', 'Honda', 'Matic', 110, 2023, 'Pink', 'B 7890 MNO', 60000, 'Tersedia', 'Motor matic irit dan praktis untuk mobilitas harian', 'https://images.unsplash.com/photo-1612522862204-5c8bfc6f1b1b?w=500'],
        ['Yamaha Mio M3', 'Yamaha', 'Matic', 125, 2022, 'Kuning', 'B 2345 PQR', 65000, 'Disewa', 'Motor matic stylish dengan handling yang mudah dan nyaman', 'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=500'],
        ['Honda Scoopy', 'Honda', 'Matic', 110, 2023, 'Coklat', 'B 6789 STU', 70000, 'Tersedia', 'Motor retro klasik dengan kenyamanan maksimal untuk berkendara santai', 'https://images.unsplash.com/photo-1619563141931-5a4a1f8a3e55?w=500'],
        ['Yamaha Fino', 'Yamaha', 'Matic', 125, 2022, 'Ungu', 'B 1357 VWX', 70000, 'Tersedia', 'Motor feminine dengan desain elegan dan fitur praktis', 'https://images.unsplash.com/photo-1558980664-769d59546b3d?w=500'],
        ['Honda CBR150R', 'Honda', 'Sport', 150, 2023, 'Merah', 'B 2468 YZA', 150000, 'Tersedia', 'Motor sport berkelas dengan performa tinggi dan aerodinamis', 'https://images.unsplash.com/photo-1558981852-426c6c22a060?w=500'],
        ['Yamaha R15', 'Yamaha', 'Sport', 155, 2023, 'Biru', 'B 1122 BCD', 150000, 'Tersedia', 'Motor sport racing dengan teknologi MotoGP dan handling presisi', 'https://images.unsplash.com/photo-1558981359-219d6364c9c8?w=500']
    ];
    
    $stmt = $conn->prepare("INSERT INTO motors (nama_motor, merk, jenis, cc, tahun, warna, plat_nomor, harga_per_hari, status, deskripsi, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($motors as $motor) {
        $stmt->bind_param("sssiissdsss", ...$motor);
        if ($stmt->execute()) {
            echo "✓ Inserted: {$motor[0]}<br>";
        } else {
            echo "✗ Error: {$motor[0]} - " . $stmt->error . "<br>";
        }
    }
    
    $stmt->close();
    echo "<br>Sample data inserted successfully!<br>";
} else {
    echo "<br>Motors table already has data ({$row['count']} records)<br>";
}

echo "<br><strong>Setup completed!</strong><br>";
echo "<a href='index.php'>Go to Homepage</a> | <a href='motors.php'>View Motors</a>";

$conn->close();
?>
