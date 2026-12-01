<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Motor - Rental Motor</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/luxury.css">
    <link rel="stylesheet" href="assets/css/motors-premium.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body class="motors-premium-body">
    <!-- Video Background -->
    <video autoplay muted loop playsinline class="motors-video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    
    <!-- Video Overlay -->
    <div class="motors-video-overlay"></div>
    
    <!-- Content Wrapper -->
    <div class="motors-content-wrapper">
    
    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Premium Hero Section -->
    <section class="motors-hero">
        <div class="motors-hero-bg">
            <div class="hero-shape shape-1"></div>
            <div class="hero-shape shape-2"></div>
            <div class="hero-shape shape-3"></div>
        </div>
        
        <div class="container mx-auto px-4 py-16 relative z-10">
            <div class="text-center" data-aos="fade-down">
                <span class="premium-badge">
                    <i class="fas fa-motorcycle mr-2"></i>
                    Premium Collection
                </span>
                <h1 class="motors-title">Koleksi Motor <span class="gradient-text-motors">Premium</span></h1>
                <p class="motors-subtitle">Pilih motor impian Anda dari koleksi terbaik kami</p>
            </div>
        </div>
    </section>

    <!-- Filter Section Premium -->
    <section class="filter-section">
        <div class="container mx-auto px-4">
            <div class="filter-card" data-aos="fade-up">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-search mr-2"></i>Cari Motor
                        </label>
                        <div class="input-with-icon">
                            <input 
                                type="text" 
                                id="searchInput"
                                class="premium-input"
                                placeholder="Nama atau merk...">
                            <i class="fas fa-search input-icon"></i>
                        </div>
                    </div>
                    
                    <!-- Jenis -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-layer-group mr-2"></i>Jenis Motor
                        </label>
                        <select id="filterJenis" class="premium-select">
                            <option value="">Semua Jenis</option>
                            <option value="Matic">Matic</option>
                            <option value="Manual">Manual</option>
                            <option value="Sport">Sport</option>
                        </select>
                    </div>
                    
                    <!-- Status -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-info-circle mr-2"></i>Status
                        </label>
                        <select id="filterStatus" class="premium-select">
                            <option value="">Semua Status</option>
                            <option value="Tersedia" selected>Tersedia</option>
                            <option value="Disewa">Disewa</option>
                            <option value="Service">Service</option>
                        </select>
                    </div>
                    
                    <!-- Reset Button -->
                    <div class="filter-group flex items-end">
                        <button id="btnReset" class="premium-btn-reset">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </button>
                    </div>
                </div>
                
                <!-- Result Count -->
                <div class="result-count">
                    <i class="fas fa-motorcycle mr-2"></i>
                    <span>Ditemukan <strong id="resultCount">0</strong> motor</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Motors Grid Premium -->
    <section class="motors-grid-section">
        <div class="container mx-auto px-4">
            <div id="motorsGrid" class="motors-grid">
                <!-- Motors akan diload via JavaScript -->
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="empty-state hidden" data-aos="fade-up">
                <div class="empty-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Tidak ada motor yang ditemukan</h3>
                <p>Coba ubah filter pencarian Anda</p>
                <button onclick="document.getElementById('btnReset').click()" class="premium-btn-primary">
                    <i class="fas fa-redo mr-2"></i>Reset Filter
                </button>
            </div>
        </div>
    </section>

    <!-- Premium Booking Modal -->
    <div id="bookingModal" class="modal-overlay hidden">
        <div class="modal-content modal-premium">
            <div class="modal-header-premium">
                <div>
                    <h2 class="modal-title-premium">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Booking Motor Premium
                    </h2>
                    <p class="modal-subtitle-premium">Lengkapi data untuk melanjutkan booking</p>
                </div>
                <button id="closeModal" class="modal-close-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="modal-body-premium">
                <!-- Motor Info Card -->
                <div id="motorInfo" class="motor-info-card">
                    <!-- Info motor akan diisi via JavaScript -->
                </div>

                <!-- Booking Form -->
                <form id="bookingForm">
                    <!-- Customer Data Section -->
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-user mr-2"></i>
                            Data Penyewa
                        </h3>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap *</label>
                                <input type="text" name="nama_lengkap" class="form-input-premium" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">No. KTP *</label>
                                <div class="input-with-camera">
                                    <input type="text" name="no_ktp" id="ktpInput" class="form-input-premium" required>
                                    <button 
                                        type="button" 
                                        id="btnCaptureKTP"
                                        class="camera-btn"
                                        title="Foto KTP">
                                        <i class="fas fa-camera"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">No. HP *</label>
                                <input type="tel" name="no_hp" class="form-input-premium" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-input-premium">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Alamat Lengkap *</label>
                            <textarea name="alamat" class="form-textarea-premium" rows="3" required></textarea>
                        </div>
                        
                        <!-- KTP Preview -->
                        <div id="ktpPreview" class="ktp-preview-card hidden">
                            <label class="form-label">Preview Foto KTP</label>
                            <div class="ktp-preview-container">
                                <img id="ktpImage" src="" alt="Foto KTP">
                                <button 
                                    type="button" 
                                    id="btnRemoveKTP"
                                    class="remove-ktp-btn">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Details Section -->
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            Detail Booking
                        </h3>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Tanggal Mulai *</label>
                                <input type="date" name="tanggal_mulai" id="tanggalMulai" class="form-input-premium" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Selesai *</label>
                                <input type="date" name="tanggal_selesai" id="tanggalSelesai" class="form-input-premium" required>
                            </div>
                        </div>

                        <!-- Payment Method Section -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-credit-card mr-2"></i>Metode Pembayaran *
                            </label>
                            <select name="metode_pembayaran" id="metodePembayaran" class="form-input-premium" required>
                                <option value="">Pilih Metode Pembayaran</option>
                                <optgroup label="Transfer Bank">
                                    <option value="BCA">BCA - Bank Central Asia</option>
                                    <option value="Mandiri">Mandiri - Bank Mandiri</option>
                                    <option value="BNI">BNI - Bank Negara Indonesia</option>
                                    <option value="BRI">BRI - Bank Rakyat Indonesia</option>
                                    <option value="CIMB">CIMB Niaga</option>
                                    <option value="Permata">Bank Permata</option>
                                </optgroup>
                                <optgroup label="E-Wallet">
                                    <option value="GoPay">GoPay</option>
                                    <option value="OVO">OVO</option>
                                    <option value="DANA">DANA</option>
                                    <option value="ShopeePay">ShopeePay</option>
                                    <option value="LinkAja">LinkAja</option>
                                </optgroup>
                                <optgroup label="QRIS">
                                    <option value="QRIS">QRIS (Semua E-Wallet)</option>
                                </optgroup>
                                <optgroup label="Lainnya">
                                    <option value="Cash">Tunai / Cash</option>
                                    <option value="COD">Bayar di Tempat (COD)</option>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Price Calculation -->
                        <div id="priceCalculation" class="price-calculation-card hidden">
                            <div class="price-row">
                                <span class="price-label-calc">Jumlah Hari</span>
                                <span id="jumlahHari" class="price-value-calc">0 hari</span>
                            </div>
                            <div class="price-row">
                                <span class="price-label-calc">Harga per Hari</span>
                                <span id="hargaPerHari" class="price-value-calc">Rp 0</span>
                            </div>
                            <div class="price-row-total">
                                <span class="price-label-total">Total Harga</span>
                                <span id="totalHarga" class="price-value-total">Rp 0</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-textarea-premium" rows="2" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" id="btnCancelBooking" class="btn-cancel-premium">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </button>
                        <button type="submit" class="btn-submit-premium">
                            <i class="fas fa-check mr-2"></i>
                            Konfirmasi Booking
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Kamera KTP -->
    <div id="cameraModal" class="modal-overlay hidden">
        <div class="modal-content">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Foto KTP</h2>
                    <button id="closeCameraModal" class="text-gray-500 hover:text-gray-700 text-2xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="text-center">
                    <!-- Camera View -->
                    <div id="cameraView" class="mb-4">
                        <video id="video" class="w-full rounded border" autoplay></video>
                    </div>

                    <!-- Canvas untuk capture -->
                    <canvas id="canvas" class="hidden"></canvas>

                    <!-- Instructions -->
                    <p class="text-gray-600 mb-4">
                        <i class="fas fa-info-circle text-blue-500"></i> 
                        Pastikan KTP terlihat jelas dan tidak blur
                    </p>

                    <!-- Buttons -->
                    <div class="flex space-x-3">
                        <button type="button" id="btnCancelCamera" class="btn btn-secondary flex-1">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                        <button type="button" id="btnTakePhoto" class="btn btn-primary flex-1">
                            <i class="fas fa-camera mr-1"></i> Ambil Foto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Floating WhatsApp -->
    <?php include 'includes/floating-wa.php'; ?>

    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/motors.js"></script>
</body>
</html>

    </div><!-- End motors-content-wrapper -->
