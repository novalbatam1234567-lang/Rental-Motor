// Motors Page JavaScript - Premium Version

let allMotors = [];
let selectedMotor = null;
let ktpPhotoData = null;
let stream = null;

document.addEventListener('DOMContentLoaded', () => {
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    loadMotors();
    setupFilters();
    setupBookingModal();
    setupCameraModal();
});

// Load motors from API
async function loadMotors() {
    const grid = document.getElementById('motorsGrid');
    utils.showLoading(grid);
    
    try {
        const data = await utils.apiRequest('/motors.php');
        
        if (data.success) {
            allMotors = data.data;
            applyFilters();
        } else {
            grid.innerHTML = '<p class="text-center text-red-500">Gagal memuat data motor</p>';
        }
    } catch (error) {
        console.error('Error loading motors:', error);
        grid.innerHTML = '<p class="text-center text-red-500">Terjadi kesalahan</p>';
    }
}

// Setup filter handlers
function setupFilters() {
    const searchInput = document.getElementById('searchInput');
    const filterJenis = document.getElementById('filterJenis');
    const filterStatus = document.getElementById('filterStatus');
    const btnReset = document.getElementById('btnReset');
    
    searchInput.addEventListener('input', applyFilters);
    filterJenis.addEventListener('change', applyFilters);
    filterStatus.addEventListener('change', applyFilters);
    
    btnReset.addEventListener('click', () => {
        searchInput.value = '';
        filterJenis.value = '';
        filterStatus.value = 'Tersedia';
        applyFilters();
    });
}

// Apply filters
function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const jenis = document.getElementById('filterJenis').value;
    const status = document.getElementById('filterStatus').value;
    
    let filtered = allMotors;
    
    if (status) {
        filtered = filtered.filter(m => m.status === status);
    }
    
    if (jenis) {
        filtered = filtered.filter(m => m.jenis === jenis);
    }
    
    if (searchTerm) {
        filtered = filtered.filter(m => 
            m.nama_motor.toLowerCase().includes(searchTerm) ||
            m.merk.toLowerCase().includes(searchTerm)
        );
    }
    
    displayMotors(filtered);
}

// Display motors with premium cards
function displayMotors(motors) {
    const grid = document.getElementById('motorsGrid');
    const emptyState = document.getElementById('emptyState');
    const resultCount = document.getElementById('resultCount');
    
    resultCount.textContent = motors.length;
    
    if (motors.length === 0) {
        grid.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
    }
    
    grid.classList.remove('hidden');
    emptyState.classList.add('hidden');
    
    grid.innerHTML = motors.map((motor, index) => {
        const statusClass = getStatusClass(motor.status);
        const statusText = motor.status;
        
        // Fallback gradient colors based on jenis
        const gradients = {
            'Matic': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'Manual': 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
            'Sport': 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)'
        };
        
        const motorGradient = gradients[motor.jenis] || gradients['Matic'];
        const motorImage = motor.foto || '';
        
        console.log('Motor:', motor.nama_motor, 'Foto URL:', motor.foto); // Debug log
        
        return `
            <div class="motor-card-premium" data-aos="fade-up" data-aos-delay="${index * 100}">
                <!-- Motor Image -->
                <div class="motor-image-container" style="background: ${motorGradient};">
                    <div class="motor-image-bg"></div>
                    ${motorImage ? `
                        <img src="${motorImage}" 
                             alt="${motor.nama_motor}" 
                             crossorigin="anonymous"
                             onload="this.style.opacity='1'; console.log('✓ Image loaded:', '${motor.nama_motor}')"
                             onerror="this.style.display='none'; console.error('✗ Image failed:', '${motor.nama_motor}');"
                             style="opacity: 0; transition: opacity 0.3s ease;">
                    ` : ''}
                    <i class="fas fa-motorcycle motor-icon-large"></i>
                    
                    <!-- Status Badge -->
                    <div class="motor-badge badge-${statusClass}">
                        <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i>
                        ${statusText}
                    </div>
                    
                    <!-- Category Badge -->
                    <div class="motor-category">
                        <i class="fas fa-tag mr-1"></i>
                        ${motor.jenis}
                    </div>
                </div>
                
                <!-- Motor Content -->
                <div class="motor-content">
                    <!-- Header -->
                    <div class="motor-header">
                        <h3 class="motor-name">${motor.nama_motor}</h3>
                        <div class="motor-specs">
                            <span class="motor-spec-item">
                                <i class="fas fa-industry"></i>
                                ${motor.merk}
                            </span>
                            <span class="motor-spec-item">
                                <i class="fas fa-cog"></i>
                                ${motor.cc}cc
                            </span>
                            <span class="motor-spec-item">
                                <i class="fas fa-calendar"></i>
                                ${motor.tahun}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Features -->
                    <div class="motor-features">
                        <span class="feature-badge">
                            <i class="fas fa-palette mr-1"></i>
                            ${motor.warna}
                        </span>
                        <span class="feature-badge">
                            <i class="fas fa-id-card mr-1"></i>
                            ${motor.plat_nomor}
                        </span>
                    </div>
                    
                    <!-- Description -->
                    <p class="motor-description">
                        ${motor.deskripsi || 'Motor berkualitas tinggi dengan performa optimal dan kenyamanan berkendara maksimal'}
                    </p>
                    
                    <!-- Footer -->
                    <div class="motor-footer">
                        <div class="motor-price">
                            <span class="price-label">Harga Sewa</span>
                            <div>
                                <span class="price-amount">${utils.formatCurrency(motor.harga_per_hari)}</span>
                                <span class="price-period">/hari</span>
                            </div>
                        </div>
                        
                        ${motor.status === 'Tersedia' ? `
                            <button onclick="openBookingModal(${motor.id})" class="btn-book-premium">
                                <i class="fas fa-calendar-check"></i>
                                <span>Book Now</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        ` : `
                            <button class="btn-book-premium" style="opacity: 0.5; cursor: not-allowed;" disabled>
                                <i class="fas fa-ban"></i>
                                <span>Tidak Tersedia</span>
                            </button>
                        `}
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Get status class for badge
function getStatusClass(status) {
    const statusMap = {
        'Tersedia': 'available',
        'Disewa': 'rented',
        'Service': 'service'
    };
    return statusMap[status] || 'available';
}

// Setup booking modal
function setupBookingModal() {
    const modal = document.getElementById('bookingModal');
    const closeBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('btnCancelBooking');
    const form = document.getElementById('bookingForm');
    const tanggalMulai = document.getElementById('tanggalMulai');
    const tanggalSelesai = document.getElementById('tanggalSelesai');
    
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    tanggalMulai.min = today;
    
    closeBtn.addEventListener('click', closeBookingModal);
    cancelBtn.addEventListener('click', closeBookingModal);
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeBookingModal();
    });
    
    // Calculate price on date change
    tanggalMulai.addEventListener('change', () => {
        tanggalSelesai.min = tanggalMulai.value;
        calculatePrice();
    });
    
    tanggalSelesai.addEventListener('change', calculatePrice);
    
    // Form submit
    form.addEventListener('submit', handleBookingSubmit);
}

// Open booking modal with premium design
function openBookingModal(motorId) {
    selectedMotor = allMotors.find(m => m.id == motorId);
    
    if (!selectedMotor) return;
    
    const modal = document.getElementById('bookingModal');
    const motorInfo = document.getElementById('motorInfo');
    
    motorInfo.innerHTML = `
        <div class="flex items-center gap-4">
            <div class="flex-shrink-0">
                <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-700 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-motorcycle text-white text-3xl"></i>
                </div>
            </div>
            <div class="flex-1">
                <h3 class="text-2xl font-900 text-gray-900 mb-1">${selectedMotor.nama_motor}</h3>
                <p class="text-gray-600 mb-2">${selectedMotor.merk} • ${selectedMotor.jenis} • ${selectedMotor.cc}cc</p>
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-purple-100 text-purple-700">
                        <i class="fas fa-palette mr-1"></i> ${selectedMotor.warna}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">
                        <i class="fas fa-id-card mr-1"></i> ${selectedMotor.plat_nomor}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600 mb-1">Harga Sewa</p>
                <p class="text-3xl font-900 text-purple-600">${utils.formatCurrency(selectedMotor.harga_per_hari)}</p>
                <p class="text-sm text-gray-500">per hari</p>
            </div>
        </div>
    `;
    
    // Reset form
    document.getElementById('bookingForm').reset();
    document.getElementById('priceCalculation').classList.add('hidden');
    document.getElementById('ktpPreview').classList.add('hidden');
    
    // Set min date
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggalMulai').min = today;
    
    modal.classList.remove('hidden');
    
    // Animate modal entrance
    setTimeout(() => {
        modal.querySelector('.modal-content').style.transform = 'scale(1)';
        modal.querySelector('.modal-content').style.opacity = '1';
    }, 10);
}

// Close booking modal
function closeBookingModal() {
    document.getElementById('bookingModal').classList.add('hidden');
    selectedMotor = null;
    ktpPhotoData = null;
    
    // Reset preview
    document.getElementById('ktpPreview').classList.add('hidden');
    document.getElementById('ktpImage').src = '';
}

// Calculate price
function calculatePrice() {
    if (!selectedMotor) return;
    
    const tanggalMulai = document.getElementById('tanggalMulai').value;
    const tanggalSelesai = document.getElementById('tanggalSelesai').value;
    
    if (!tanggalMulai || !tanggalSelesai) return;
    
    const date1 = new Date(tanggalMulai);
    const date2 = new Date(tanggalSelesai);
    const diffTime = date2 - date1;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays <= 0) return;
    
    const totalHarga = diffDays * selectedMotor.harga_per_hari;
    
    document.getElementById('jumlahHari').textContent = `${diffDays} hari`;
    document.getElementById('hargaPerHari').textContent = utils.formatCurrency(selectedMotor.harga_per_hari);
    document.getElementById('totalHarga').textContent = utils.formatCurrency(totalHarga);
    document.getElementById('priceCalculation').classList.remove('hidden');
}

// Handle booking submit
async function handleBookingSubmit(e) {
    e.preventDefault();
    
    if (!selectedMotor) return;
    
    const formData = new FormData(e.target);
    const bookingData = {
        customer: {
            nama_lengkap: formData.get('nama_lengkap'),
            no_ktp: formData.get('no_ktp'),
            no_hp: formData.get('no_hp'),
            email: formData.get('email'),
            alamat: formData.get('alamat')
        },
        motor_id: selectedMotor.id,
        tanggal_mulai: formData.get('tanggal_mulai'),
        tanggal_selesai: formData.get('tanggal_selesai'),
        catatan: formData.get('catatan')
    };
    
    try {
        const data = await utils.apiRequest('/bookings.php', {
            method: 'POST',
            body: JSON.stringify(bookingData)
        });
        
        if (data.success) {
            utils.showAlert('Booking berhasil! Silakan tunggu konfirmasi admin.');
            closeBookingModal();
            loadMotors(); // Reload motors
        } else {
            utils.showAlert('Gagal: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        utils.showAlert('Terjadi kesalahan saat booking');
    }
}

// Make function global
window.openBookingModal = openBookingModal;


// Setup camera modal
function setupCameraModal() {
    const btnCapture = document.getElementById('btnCaptureKTP');
    const cameraModal = document.getElementById('cameraModal');
    const closeCameraBtn = document.getElementById('closeCameraModal');
    const cancelCameraBtn = document.getElementById('btnCancelCamera');
    const takePhotoBtn = document.getElementById('btnTakePhoto');
    const btnRemoveKTP = document.getElementById('btnRemoveKTP');
    
    btnCapture.addEventListener('click', openCamera);
    closeCameraBtn.addEventListener('click', closeCamera);
    cancelCameraBtn.addEventListener('click', closeCamera);
    takePhotoBtn.addEventListener('click', takePhoto);
    btnRemoveKTP.addEventListener('click', removeKTPPhoto);
    
    cameraModal.addEventListener('click', (e) => {
        if (e.target === cameraModal) closeCamera();
    });
}

// Open camera
async function openCamera() {
    const cameraModal = document.getElementById('cameraModal');
    const video = document.getElementById('video');
    
    try {
        // Request camera access
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                facingMode: 'environment', // Use back camera on mobile
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        
        video.srcObject = stream;
        cameraModal.classList.remove('hidden');
        
    } catch (error) {
        console.error('Error accessing camera:', error);
        
        if (error.name === 'NotAllowedError') {
            utils.showAlert('Akses kamera ditolak. Silakan izinkan akses kamera di browser Anda.');
        } else if (error.name === 'NotFoundError') {
            utils.showAlert('Kamera tidak ditemukan pada perangkat Anda.');
        } else {
            utils.showAlert('Gagal mengakses kamera: ' + error.message);
        }
    }
}

// Close camera
function closeCamera() {
    const cameraModal = document.getElementById('cameraModal');
    const video = document.getElementById('video');
    
    // Stop camera stream
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    
    video.srcObject = null;
    cameraModal.classList.add('hidden');
}

// Take photo
function takePhoto() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const ktpImage = document.getElementById('ktpImage');
    const ktpPreview = document.getElementById('ktpPreview');
    const ktpInput = document.getElementById('ktpInput');
    
    // Set canvas size to video size
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    // Draw video frame to canvas
    const context = canvas.getContext('2d');
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    // Convert to base64
    ktpPhotoData = canvas.toDataURL('image/jpeg', 0.8);
    
    // Show preview
    ktpImage.src = ktpPhotoData;
    ktpPreview.classList.remove('hidden');
    
    // Auto fill KTP number placeholder
    ktpInput.value = ktpInput.value || 'Lihat foto KTP';
    
    // Close camera
    closeCamera();
    
    utils.showAlert('Foto KTP berhasil diambil!');
}

// Remove KTP photo
function removeKTPPhoto() {
    ktpPhotoData = null;
    document.getElementById('ktpPreview').classList.add('hidden');
    document.getElementById('ktpImage').src = '';
    document.getElementById('ktpInput').value = '';
}

// Make function global
window.openBookingModal = openBookingModal;
