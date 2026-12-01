<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Check session timeout (30 minutes)
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 1800)) {
    session_destroy();
    header('Location: login.php?timeout=1');
    exit();
}

// Update last activity time
$_SESSION['login_time'] = time();

$admin_name = $_SESSION['admin_name'] ?? 'Administrator';
$admin_username = $_SESSION['admin_username'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Rental Motor Premium</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/admin-premium.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="admin-premium-body">
    <!-- Video Background -->
    <video autoplay muted loop playsinline class="admin-video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    
    <!-- Video Overlay -->
    <div class="admin-video-overlay"></div>
    
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <i class="fas fa-crown"></i>
            </div>
            <div class="sidebar-logo-text">
                <h2>RentaLux</h2>
                <p>Admin Panel</p>
            </div>
        </div>
        
        <nav class="sidebar-menu">
            <div class="sidebar-menu-title">Menu Utama</div>
            
            <div class="sidebar-menu-item">
                <a href="admin.php" class="sidebar-menu-link active">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            
            <div class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link" data-view="motors">
                    <i class="fas fa-motorcycle"></i>
                    <span>Kelola Motor</span>
                </a>
            </div>
            
            <div class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link" data-view="bookings">
                    <i class="fas fa-calendar-check"></i>
                    <span>Kelola Booking</span>
                </a>
            </div>

            <div class="sidebar-menu-item">
                <a href="customers.php" class="sidebar-menu-link">
                    <i class="fas fa-users"></i>
                    <span>Kelola Pelanggan</span>
                </a>
            </div>

            <div class="sidebar-menu-item">
                <a href="payments.php" class="sidebar-menu-link">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Pembayaran</span>
                </a>
            </div>

            <div class="sidebar-menu-item">
                <a href="reports.php" class="sidebar-menu-link">
                    <i class="fas fa-file-invoice"></i>
                    <span>Laporan</span>
                </a>
            </div>
            
            <div class="sidebar-menu-title" style="margin-top: 30px;">Pengaturan</div>

            <div class="sidebar-menu-item">
                <a href="testimonials-admin.php" class="sidebar-menu-link">
                    <i class="fas fa-star"></i>
                    <span>Testimoni</span>
                </a>
            </div>

            <div class="sidebar-menu-item">
                <a href="promos-admin.php" class="sidebar-menu-link">
                    <i class="fas fa-tags"></i>
                    <span>Promo & Diskon</span>
                </a>
            </div>

            <div class="sidebar-menu-item">
                <a href="settings.php" class="sidebar-menu-link">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
            </div>
            
            <div class="sidebar-menu-title" style="margin-top: 30px;">Lainnya</div>
            
            <div class="sidebar-menu-item">
                <a href="index.php" class="sidebar-menu-link">
                    <i class="fas fa-home"></i>
                    <span>Ke Homepage</span>
                </a>
            </div>
        </nav>
    </aside>
    
    <!-- Topbar -->
    <header class="admin-topbar">
        <div class="topbar-left">
            <h1 id="page-title">Dashboard</h1>
        </div>
        
        <div class="topbar-right">
            <div class="topbar-search">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari motor, booking...">
            </div>
            
            <div class="topbar-user">
                <div class="topbar-user-avatar">
                    <?php echo strtoupper(substr($admin_name, 0, 1)); ?>
                </div>
                <div class="topbar-user-info">
                    <div class="topbar-user-name"><?php echo htmlspecialchars($admin_name); ?></div>
                    <div class="topbar-user-role">@<?php echo htmlspecialchars($admin_username); ?></div>
                </div>
            </div>
            
            <a href="logout.php" class="topbar-logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </header>
    
    <!-- Main Content -->
    <div class="admin-content">
        <!-- Dashboard View -->
        <div id="dashboard-view">
            <!-- Stats Cards -->
            <div class="stats-grid" data-aos="fade-up">
                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card-content">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title">Total Motor</div>
                                <div class="stat-card-value" id="stat-motors">0</div>
                                <div class="stat-card-change positive">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>12% dari bulan lalu</span>
                                </div>
                            </div>
                            <div class="stat-card-icon primary">
                                <i class="fas fa-motorcycle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card-content">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title">Total Booking</div>
                                <div class="stat-card-value" id="stat-bookings">0</div>
                                <div class="stat-card-change positive">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>8% dari bulan lalu</span>
                                </div>
                            </div>
                            <div class="stat-card-icon success">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card-content">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title">Motor Tersedia</div>
                                <div class="stat-card-value" id="stat-available">0</div>
                                <div class="stat-card-change positive">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Siap disewa</span>
                                </div>
                            </div>
                            <div class="stat-card-icon warning">
                                <i class="fas fa-check-double"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card-content">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title">Pendapatan</div>
                                <div class="stat-card-value" id="stat-revenue">Rp 0</div>
                                <div class="stat-card-change positive">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>15% dari bulan lalu</span>
                                </div>
                            </div>
                            <div class="stat-card-icon secondary">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts & Analytics -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
                <!-- Revenue Chart -->
                <div class="content-section" data-aos="fade-up" data-aos-delay="500">
                    <div class="section-header">
                        <h2 class="section-title"><i class="fas fa-chart-line"></i> Grafik Pendapatan Bulanan</h2>
                        <select class="form-select" style="width: auto;">
                            <option>2024</option>
                            <option>2023</option>
                        </select>
                    </div>
                    <div style="padding: 20px;">
                        <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="content-section" data-aos="fade-up" data-aos-delay="550">
                    <div class="section-header">
                        <h2 class="section-title"><i class="fas fa-bolt"></i> Statistik Cepat</h2>
                    </div>
                    <div style="padding: 20px;">
                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Motor Disewa</span>
                                <span style="color: #fff; font-weight: 700;">40%</span>
                            </div>
                            <div style="background: rgba(255,255,255,0.1); height: 8px; border-radius: 10px; overflow: hidden;">
                                <div style="background: linear-gradient(90deg, #667eea, #764ba2); width: 40%; height: 100%;"></div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Motor Tersedia</span>
                                <span style="color: #fff; font-weight: 700;">60%</span>
                            </div>
                            <div style="background: rgba(255,255,255,0.1); height: 8px; border-radius: 10px; overflow: hidden;">
                                <div style="background: linear-gradient(90deg, #43e97b, #38f9d7); width: 60%; height: 100%;"></div>
                            </div>
                        </div>

                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Motor Service</span>
                                <span style="color: #fff; font-weight: 700;">5%</span>
                            </div>
                            <div style="background: rgba(255,255,255,0.1); height: 8px; border-radius: 10px; overflow: hidden;">
                                <div style="background: linear-gradient(90deg, #f093fb, #f5576c); width: 5%; height: 100%;"></div>
                            </div>
                        </div>

                        <div style="background: linear-gradient(135deg, rgba(102,126,234,0.2), rgba(118,75,162,0.2)); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 20px; margin-top: 20px;">
                            <div style="font-size: 0.85rem; color: rgba(255,255,255,0.6); margin-bottom: 5px;">Target Bulanan</div>
                            <div style="font-size: 1.8rem; font-weight: 800; color: #fff; margin-bottom: 10px;">Rp 50 Juta</div>
                            <div style="font-size: 0.9rem; color: rgba(255,255,255,0.7);">
                                <i class="fas fa-check-circle" style="color: #43e97b;"></i> 
                                78% tercapai
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Motor Performance & Recent Activities -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                <!-- Top Motors -->
                <div class="content-section" data-aos="fade-up" data-aos-delay="600">
                    <div class="section-header">
                        <h2 class="section-title"><i class="fas fa-trophy"></i> Motor Terlaris</h2>
                    </div>
                    <div style="padding: 20px;">
                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 12px; margin-bottom: 15px; border-left: 4px solid #FFD700;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #FFD700, #FFA500); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: #000;">1</div>
                            <div style="flex: 1;">
                                <div style="color: #fff; font-weight: 700; margin-bottom: 5px;">Honda PCX 160</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">45 kali disewa bulan ini</div>
                            </div>
                            <div style="font-size: 1.5rem; color: #FFD700;">
                                <i class="fas fa-crown"></i>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 12px; margin-bottom: 15px; border-left: 4px solid #C0C0C0;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #C0C0C0, #808080); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: #000;">2</div>
                            <div style="flex: 1;">
                                <div style="color: #fff; font-weight: 700; margin-bottom: 5px;">Yamaha NMAX</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">38 kali disewa bulan ini</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 12px; margin-bottom: 15px; border-left: 4px solid #CD7F32;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #CD7F32, #8B4513); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: #fff;">3</div>
                            <div style="flex: 1;">
                                <div style="color: #fff; font-weight: 700; margin-bottom: 5px;">Honda Vario 160</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">32 kali disewa bulan ini</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                            <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 800; color: rgba(255,255,255,0.5);">4</div>
                            <div style="flex: 1;">
                                <div style="color: #fff; font-weight: 700; margin-bottom: 5px;">Yamaha Aerox</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">28 kali disewa bulan ini</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="content-section" data-aos="fade-up" data-aos-delay="650">
                    <div class="section-header">
                        <h2 class="section-title"><i class="fas fa-clock"></i> Aktivitas Terbaru</h2>
                    </div>
                    <div style="padding: 20px; max-height: 450px; overflow-y: auto;">
                        <div style="position: relative; padding-left: 30px; margin-bottom: 25px;">
                            <div style="position: absolute; left: 0; top: 5px; width: 10px; height: 10px; background: #43e97b; border-radius: 50%; box-shadow: 0 0 0 4px rgba(67,233,123,0.2);"></div>
                            <div style="position: absolute; left: 4px; top: 15px; width: 2px; height: calc(100% + 10px); background: rgba(255,255,255,0.1);"></div>
                            <div style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin-bottom: 5px;">2 menit yang lalu</div>
                            <div style="color: #fff; font-weight: 600; margin-bottom: 3px;">Booking Baru</div>
                            <div style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Budi Santoso booking Honda PCX 160</div>
                        </div>

                        <div style="position: relative; padding-left: 30px; margin-bottom: 25px;">
                            <div style="position: absolute; left: 0; top: 5px; width: 10px; height: 10px; background: #667eea; border-radius: 50%; box-shadow: 0 0 0 4px rgba(102,126,234,0.2);"></div>
                            <div style="position: absolute; left: 4px; top: 15px; width: 2px; height: calc(100% + 10px); background: rgba(255,255,255,0.1);"></div>
                            <div style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin-bottom: 5px;">15 menit yang lalu</div>
                            <div style="color: #fff; font-weight: 600; margin-bottom: 3px;">Motor Dikembalikan</div>
                            <div style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Siti Aminah mengembalikan Yamaha NMAX</div>
                        </div>

                        <div style="position: relative; padding-left: 30px; margin-bottom: 25px;">
                            <div style="position: absolute; left: 0; top: 5px; width: 10px; height: 10px; background: #f093fb; border-radius: 50%; box-shadow: 0 0 0 4px rgba(240,147,251,0.2);"></div>
                            <div style="position: absolute; left: 4px; top: 15px; width: 2px; height: calc(100% + 10px); background: rgba(255,255,255,0.1);"></div>
                            <div style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin-bottom: 5px;">1 jam yang lalu</div>
                            <div style="color: #fff; font-weight: 600; margin-bottom: 3px;">Pembayaran Diterima</div>
                            <div style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Rp 300.000 dari Andi Pratama</div>
                        </div>

                        <div style="position: relative; padding-left: 30px; margin-bottom: 25px;">
                            <div style="position: absolute; left: 0; top: 5px; width: 10px; height: 10px; background: #fbbf24; border-radius: 50%; box-shadow: 0 0 0 4px rgba(251,191,36,0.2);"></div>
                            <div style="position: absolute; left: 4px; top: 15px; width: 2px; height: calc(100% + 10px); background: rgba(255,255,255,0.1);"></div>
                            <div style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin-bottom: 5px;">2 jam yang lalu</div>
                            <div style="color: #fff; font-weight: 600; margin-bottom: 3px;">Motor Masuk Service</div>
                            <div style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Honda Vario 160 - Service berkala</div>
                        </div>

                        <div style="position: relative; padding-left: 30px; margin-bottom: 25px;">
                            <div style="position: absolute; left: 0; top: 5px; width: 10px; height: 10px; background: #4facfe; border-radius: 50%; box-shadow: 0 0 0 4px rgba(79,172,254,0.2);"></div>
                            <div style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin-bottom: 5px;">3 jam yang lalu</div>
                            <div style="color: #fff; font-weight: 600; margin-bottom: 3px;">Motor Tersedia</div>
                            <div style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Yamaha Aerox selesai service</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="content-section" data-aos="fade-up" data-aos-delay="700" style="margin-bottom: 30px;">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-bolt"></i> Aksi Cepat</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; padding: 20px;">
                    <button onclick="showView('motors')" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 16px; padding: 25px; color: #fff; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; gap: 12px;">
                        <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div style="font-weight: 700; font-size: 1.1rem;">Tambah Motor</div>
                    </button>

                    <button onclick="showView('bookings')" style="background: linear-gradient(135deg, #43e97b, #38f9d7); border: none; border-radius: 16px; padding: 25px; color: #000; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; gap: 12px;">
                        <div style="width: 60px; height: 60px; background: rgba(0,0,0,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div style="font-weight: 700; font-size: 1.1rem;">Lihat Booking</div>
                    </button>

                    <button style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; border-radius: 16px; padding: 25px; color: #fff; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; gap: 12px;">
                        <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div style="font-weight: 700; font-size: 1.1rem;">Laporan Bulanan</div>
                    </button>

                    <button style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; border-radius: 16px; padding: 25px; color: #000; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; gap: 12px;">
                        <div style="width: 60px; height: 60px; background: rgba(0,0,0,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div style="font-weight: 700; font-size: 1.1rem;">Motor Service</div>
                    </button>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="content-section" data-aos="fade-up" data-aos-delay="750">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-history"></i> Booking Terbaru</h2>
                    <button class="btn-premium" onclick="showView('bookings')">
                        <i class="fas fa-eye"></i> Lihat Semua
                    </button>
                </div>
                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Motor</th>
                                <th>Tanggal Sewa</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="dashboard-bookings">
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <div class="loading-spinner"></div>
                                    <p>Memuat data...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Motors View -->
        <div id="motors-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-motorcycle"></i> Manajemen Motor</h2>
                    <div class="section-actions">
                        <button class="btn-premium secondary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <button class="btn-premium" id="btn-add-motor">
                            <i class="fas fa-plus"></i> Tambah Motor
                        </button>
                    </div>
                </div>
                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Motor</th>
                                <th>Merek</th>
                                <th>Harga/Hari</th>
                                <th>Tahun</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="motors-table">
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <div class="loading-spinner"></div>
                                    <p>Memuat data motor...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Bookings View -->
        <div id="bookings-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-calendar-alt"></i> Manajemen Booking</h2>
                    <div class="section-actions">
                        <button class="btn-premium secondary">
                            <i class="fas fa-filter"></i> Filter Status
                        </button>
                        <button class="btn-premium secondary">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>No. HP</th>
                                <th>Motor</th>
                                <th>Tanggal Sewa</th>
                                <th>Durasi</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bookings-table">
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <div class="loading-spinner"></div>
                                    <p>Memuat data booking...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Customers View -->
        <div id="customers-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-users"></i> Manajemen Pelanggan</h2>
                    <div class="section-actions">
                        <button class="btn-premium secondary">
                            <i class="fas fa-search"></i> Cari Pelanggan
                        </button>
                        <button class="btn-premium">
                            <i class="fas fa-user-plus"></i> Tambah Pelanggan
                        </button>
                    </div>
                </div>

                <!-- Customer Stats -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-users" style="font-size: 1.5rem; color: #fff;"></i>
                            </div>
                            <div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 5px;">Total Pelanggan</div>
                                <div style="color: #fff; font-size: 1.8rem; font-weight: 800;">156</div>
                            </div>
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #43e97b, #38f9d7); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user-check" style="font-size: 1.5rem; color: #000;"></i>
                            </div>
                            <div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 5px;">Pelanggan Aktif</div>
                                <div style="color: #fff; font-size: 1.8rem; font-weight: 800;">89</div>
                            </div>
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-crown" style="font-size: 1.5rem; color: #fff;"></i>
                            </div>
                            <div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 5px;">Pelanggan VIP</div>
                                <div style="color: #fff; font-size: 1.8rem; font-weight: 800;">23</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Total Sewa</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#C001</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700;">BW</div>
                                        <span>Budi Wijaya</span>
                                    </div>
                                </td>
                                <td>budi@email.com</td>
                                <td>081234567890</td>
                                <td><span style="background: rgba(102,126,234,0.2); color: #667eea; padding: 5px 12px; border-radius: 20px; font-weight: 600;">12 kali</span></td>
                                <td><span style="background: rgba(67,233,123,0.2); color: #43e97b; padding: 5px 12px; border-radius: 20px; font-weight: 600;">VIP</span></td>
                                <td>
                                    <button class="btn-premium secondary" style="padding: 8px 15px; font-size: 0.85rem;">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>#C002</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #43e97b, #38f9d7); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #000; font-weight: 700;">SA</div>
                                        <span>Siti Aminah</span>
                                    </div>
                                </td>
                                <td>siti@email.com</td>
                                <td>082345678901</td>
                                <td><span style="background: rgba(102,126,234,0.2); color: #667eea; padding: 5px 12px; border-radius: 20px; font-weight: 600;">8 kali</span></td>
                                <td><span style="background: rgba(251,191,36,0.2); color: #fbbf24; padding: 5px 12px; border-radius: 20px; font-weight: 600;">Regular</span></td>
                                <td>
                                    <button class="btn-premium secondary" style="padding: 8px 15px; font-size: 0.85rem;">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Payments View -->
        <div id="payments-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-money-bill-wave"></i> Manajemen Pembayaran</h2>
                    <div class="section-actions">
                        <button class="btn-premium secondary">
                            <i class="fas fa-calendar"></i> Filter Tanggal
                        </button>
                        <button class="btn-premium secondary">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>

                <!-- Payment Stats -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px;">
                        <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 10px;">Total Pendapatan Bulan Ini</div>
                        <div style="color: #fff; font-size: 2rem; font-weight: 800; margin-bottom: 10px;">Rp 42.5 Juta</div>
                        <div style="color: #43e97b; font-size: 0.9rem;">
                            <i class="fas fa-arrow-up"></i> 15% dari bulan lalu
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px;">
                        <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 10px;">Pembayaran Lunas</div>
                        <div style="color: #fff; font-size: 2rem; font-weight: 800; margin-bottom: 10px;">145</div>
                        <div style="color: #43e97b; font-size: 0.9rem;">
                            <i class="fas fa-check-circle"></i> 95% completion rate
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px;">
                        <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 10px;">Menunggu Pembayaran</div>
                        <div style="color: #fff; font-size: 2rem; font-weight: 800; margin-bottom: 10px;">8</div>
                        <div style="color: #fbbf24; font-size: 0.9rem;">
                            <i class="fas fa-clock"></i> Perlu tindak lanjut
                        </div>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Motor</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#TRX001</td>
                                <td>Budi Wijaya</td>
                                <td>Honda PCX 160</td>
                                <td>24 Nov 2024</td>
                                <td style="color: #43e97b; font-weight: 700;">Rp 300.000</td>
                                <td>Transfer Bank</td>
                                <td><span style="background: rgba(67,233,123,0.2); color: #43e97b; padding: 5px 12px; border-radius: 20px; font-weight: 600;">Lunas</span></td>
                                <td>
                                    <button class="btn-premium secondary" style="padding: 8px 15px; font-size: 0.85rem;">
                                        <i class="fas fa-receipt"></i> Invoice
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>#TRX002</td>
                                <td>Siti Aminah</td>
                                <td>Yamaha NMAX</td>
                                <td>24 Nov 2024</td>
                                <td style="color: #fbbf24; font-weight: 700;">Rp 350.000</td>
                                <td>E-Wallet</td>
                                <td><span style="background: rgba(251,191,36,0.2); color: #fbbf24; padding: 5px 12px; border-radius: 20px; font-weight: 600;">Pending</span></td>
                                <td>
                                    <button class="btn-premium" style="padding: 8px 15px; font-size: 0.85rem;">
                                        <i class="fas fa-check"></i> Konfirmasi
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Reports View -->
        <div id="reports-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-file-invoice"></i> Laporan</h2>
                    <div class="section-actions">
                        <button class="btn-premium secondary">
                            <i class="fas fa-calendar-alt"></i> Pilih Periode
                        </button>
                        <button class="btn-premium">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px;">
                    <!-- Revenue Report -->
                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 30px;">
                        <h3 style="color: #fff; font-size: 1.3rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-chart-line" style="color: #667eea;"></i>
                            Laporan Pendapatan
                        </h3>
                        <div style="margin-bottom: 20px;">
                            <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 5px;">Total Tahun 2024</div>
                            <div style="color: #fff; font-size: 2.5rem; font-weight: 800;">Rp 450 Juta</div>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                            <div style="background: rgba(102,126,234,0.1); padding: 15px; border-radius: 12px;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Q1 2024</div>
                                <div style="color: #667eea; font-size: 1.3rem; font-weight: 700;">Rp 95 Jt</div>
                            </div>
                            <div style="background: rgba(102,126,234,0.1); padding: 15px; border-radius: 12px;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Q2 2024</div>
                                <div style="color: #667eea; font-size: 1.3rem; font-weight: 700;">Rp 105 Jt</div>
                            </div>
                            <div style="background: rgba(102,126,234,0.1); padding: 15px; border-radius: 12px;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Q3 2024</div>
                                <div style="color: #667eea; font-size: 1.3rem; font-weight: 700;">Rp 118 Jt</div>
                            </div>
                            <div style="background: rgba(102,126,234,0.1); padding: 15px; border-radius: 12px;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Q4 2024</div>
                                <div style="color: #43e97b; font-size: 1.3rem; font-weight: 700;">Rp 132 Jt</div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Report -->
                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 30px;">
                        <h3 style="color: #fff; font-size: 1.3rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-calendar-check" style="color: #43e97b;"></i>
                            Laporan Booking
                        </h3>
                        <div style="margin-bottom: 20px;">
                            <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 5px;">Total Booking 2024</div>
                            <div style="color: #fff; font-size: 2.5rem; font-weight: 800;">1,245</div>
                        </div>
                        <div style="display: grid; gap: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(67,233,123,0.1); border-radius: 12px;">
                                <div>
                                    <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Booking Selesai</div>
                                    <div style="color: #43e97b; font-size: 1.3rem; font-weight: 700;">1,089</div>
                                </div>
                                <i class="fas fa-check-circle" style="font-size: 2rem; color: #43e97b;"></i>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(251,191,36,0.1); border-radius: 12px;">
                                <div>
                                    <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Booking Aktif</div>
                                    <div style="color: #fbbf24; font-size: 1.3rem; font-weight: 700;">124</div>
                                </div>
                                <i class="fas fa-clock" style="font-size: 2rem; color: #fbbf24;"></i>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(240,147,251,0.1); border-radius: 12px;">
                                <div>
                                    <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Booking Dibatalkan</div>
                                    <div style="color: #f093fb; font-size: 1.3rem; font-weight: 700;">32</div>
                                </div>
                                <i class="fas fa-times-circle" style="font-size: 2rem; color: #f093fb;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials View -->
        <div id="testimonials-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-star"></i> Manajemen Testimoni</h2>
                    <button class="btn-premium">
                        <i class="fas fa-plus"></i> Tambah Testimoni
                    </button>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; padding: 20px;">
                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px;">
                        <div style="display: flex; color: #fbbf24; gap: 5px; margin-bottom: 15px;">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p style="color: rgba(255,255,255,0.8); font-style: italic; margin-bottom: 20px;">
                            "Pelayanan sangat memuaskan! Motor dalam kondisi prima, bersih, dan wangi."
                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="color: #fff; font-weight: 700;">Budi Wijaya</div>
                                <div style="color: rgba(255,255,255,0.5); font-size: 0.85rem;">Jakarta</div>
                            </div>
                            <div style="display: flex; gap: 10px;">
                                <button class="btn-premium secondary" style="padding: 8px 12px; font-size: 0.85rem;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-premium secondary" style="padding: 8px 12px; font-size: 0.85rem;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Promos View -->
        <div id="promos-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Promo & Diskon</h2>
                    <button class="btn-premium">
                        <i class="fas fa-plus"></i> Buat Promo Baru
                    </button>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; padding: 20px;">
                    <div style="background: linear-gradient(135deg, rgba(102,126,234,0.2), rgba(118,75,162,0.2)); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 30px; position: relative; overflow: hidden;">
                        <div style="position: absolute; top: 15px; right: 15px; background: #43e97b; color: #000; padding: 5px 15px; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">AKTIF</div>
                        <h3 style="color: #fff; font-size: 1.5rem; font-weight: 800; margin-bottom: 10px;">Diskon Weekend 20%</h3>
                        <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">Khusus sewa di hari Sabtu & Minggu</p>
                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <div style="background: rgba(255,255,255,0.1); padding: 10px 15px; border-radius: 10px; flex: 1;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.8rem;">Kode Promo</div>
                                <div style="color: #fff; font-weight: 700;">WEEKEND20</div>
                            </div>
                            <div style="background: rgba(255,255,255,0.1); padding: 10px 15px; border-radius: 10px; flex: 1;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.8rem;">Terpakai</div>
                                <div style="color: #fff; font-weight: 700;">45 kali</div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button class="btn-premium secondary" style="flex: 1;">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn-premium secondary" style="flex: 1;">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, rgba(240,147,251,0.2), rgba(245,87,108,0.2)); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 30px; position: relative; overflow: hidden;">
                        <div style="position: absolute; top: 15px; right: 15px; background: #fbbf24; color: #000; padding: 5px 15px; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">COMING SOON</div>
                        <h3 style="color: #fff; font-size: 1.5rem; font-weight: 800; margin-bottom: 10px;">Promo Ramadan 30%</h3>
                        <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">Diskon spesial bulan Ramadan</p>
                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <div style="background: rgba(255,255,255,0.1); padding: 10px 15px; border-radius: 10px; flex: 1;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.8rem;">Kode Promo</div>
                                <div style="color: #fff; font-weight: 700;">RAMADAN30</div>
                            </div>
                            <div style="background: rgba(255,255,255,0.1); padding: 10px 15px; border-radius: 10px; flex: 1;">
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.8rem;">Mulai</div>
                                <div style="color: #fff; font-weight: 700;">Mar 2025</div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button class="btn-premium secondary" style="flex: 1;">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn-premium secondary" style="flex: 1;">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings View -->
        <div id="settings-view" style="display:none;">
            <div class="content-section" data-aos="fade-up">
                <div class="section-header">
                    <h2 class="section-title"><i class="fas fa-cog"></i> Pengaturan</h2>
                    <button class="btn-premium">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
                <div style="padding: 30px;">
                    <div style="max-width: 800px;">
                        <h3 style="color: #fff; font-size: 1.3rem; margin-bottom: 20px;">Informasi Website</h3>
                        
                        <div class="form-group" style="margin-bottom: 25px;">
                            <label class="form-label">Nama Website</label>
                            <input type="text" class="form-input" value="RentaLux Motor" placeholder="Nama website...">
                        </div>

                        <div class="form-group" style="margin-bottom: 25px;">
                            <label class="form-label">Email Kontak</label>
                            <input type="email" class="form-input" value="info@rentalux.com" placeholder="Email kontak...">
                        </div>

                        <div class="form-group" style="margin-bottom: 25px;">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text" class="form-input" value="081234567890" placeholder="Nomor WhatsApp...">
                        </div>

                        <div class="form-group" style="margin-bottom: 25px;">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-textarea" rows="3" placeholder="Alamat lengkap...">Jl. Sudirman No. 123, Jakarta Pusat</textarea>
                        </div>

                        <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 40px 0;">

                        <h3 style="color: #fff; font-size: 1.3rem; margin-bottom: 20px;">Pengaturan Sistem</h3>

                        <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="color: #fff; font-weight: 700; margin-bottom: 5px;">Notifikasi Email</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Kirim email otomatis untuk booking baru</div>
                            </div>
                            <label style="position: relative; display: inline-block; width: 60px; height: 30px;">
                                <input type="checkbox" checked style="opacity: 0; width: 0; height: 0;">
                                <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: #667eea; border-radius: 30px; transition: 0.4s;"></span>
                            </label>
                        </div>

                        <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="color: #fff; font-weight: 700; margin-bottom: 5px;">Auto Approve Booking</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Otomatis approve booking tanpa review manual</div>
                            </div>
                            <label style="position: relative; display: inline-block; width: 60px; height: 30px;">
                                <input type="checkbox" style="opacity: 0; width: 0; height: 0;">
                                <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.2); border-radius: 30px; transition: 0.4s;"></span>
                            </label>
                        </div>

                        <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="color: #fff; font-weight: 700; margin-bottom: 5px;">Maintenance Mode</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Nonaktifkan akses publik ke website</div>
                            </div>
                            <label style="position: relative; display: inline-block; width: 60px; height: 30px;">
                                <input type="checkbox" style="opacity: 0; width: 0; height: 0;">
                                <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.2); border-radius: 30px; transition: 0.4s;"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form Motor -->
    <div id="motorModal" class="modal-overlay" style="display:none;">
        <div class="content-section" style="max-width: 800px; margin: 50px auto;">
            <div class="section-header">
                <h2 class="section-title" id="motorModalTitle">
                    <i class="fas fa-plus-circle"></i> Tambah Motor Baru
                </h2>
                <button id="closeMotorModal" class="btn-premium secondary">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>

            <form id="motorForm">
                <input type="hidden" name="id" id="motorId">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nama Motor *</label>
                        <input type="text" name="nama_motor" id="namaMotor" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Merk *</label>
                        <input type="text" name="merk" id="merk" class="form-input" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Jenis *</label>
                        <select name="jenis" id="jenis" class="form-select" required>
                            <option value="Matic">Matic</option>
                            <option value="Manual">Manual</option>
                            <option value="Sport">Sport</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">CC *</label>
                        <input type="number" name="cc" id="cc" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun *</label>
                        <input type="number" name="tahun" id="tahun" class="form-input" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Warna *</label>
                        <input type="text" name="warna" id="warna" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Plat Nomor *</label>
                        <input type="text" name="plat_nomor" id="platNomor" class="form-input" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Harga Per Hari (Rp) *</label>
                        <input type="number" name="harga_per_hari" id="hargaPerHari" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status *</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Disewa">Disewa</option>
                            <option value="Service">Service</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-textarea"></textarea>
                </div>

                <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                    <button type="button" id="btnCancelMotor" class="btn-premium secondary">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-premium">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Revenue Chart
        const ctx = document.getElementById('revenueChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Pendapatan (Juta Rp)',
                        data: [12, 19, 15, 25, 22, 30, 28, 35, 32, 38, 36, 42],
                        borderColor: 'rgb(102, 126, 234)',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: 'rgb(102, 126, 234)',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: 'rgba(255, 255, 255, 0.8)',
                                font: {
                                    size: 12,
                                    family: 'Inter'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: 'rgba(102, 126, 234, 0.5)',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y + ' Juta';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.6)',
                                font: {
                                    size: 11
                                },
                                callback: function(value) {
                                    return 'Rp ' + value + 'Jt';
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.6)',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        }

        // Add hover effects to quick action buttons
        const quickButtons = document.querySelectorAll('[onclick^="showView"]');
        quickButtons.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.02)';
                this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.3)';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
                this.style.boxShadow = 'none';
            });
        });
    </script>
    
    <!-- JavaScript -->
    <script src="assets/js/admin.js"></script>
</body>
</html>
