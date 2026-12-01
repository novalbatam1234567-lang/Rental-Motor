// Admin JavaScript

// Sidebar Navigation
function showView(viewName) {
    // Hide all views
    document.getElementById('dashboard-view').style.display = 'none';
    document.getElementById('motors-view').style.display = 'none';
    document.getElementById('bookings-view').style.display = 'none';
    
    // Show selected view
    document.getElementById(viewName + '-view').style.display = 'block';
    
    // Update active menu
    document.querySelectorAll('.sidebar-menu-link').forEach(link => {
        link.classList.remove('active');
    });
    document.querySelector(`[data-view="${viewName}"]`).classList.add('active');
    
    // Update page title
    const titles = {
        'dashboard': 'Dashboard',
        'motors': 'Kelola Motor',
        'bookings': 'Kelola Booking'
    };
    document.getElementById('page-title').textContent = titles[viewName];
    
    // Load data for the view
    if (viewName === 'motors') {
        loadMotors();
    } else if (viewName === 'bookings') {
        loadBookings();
    }
}

// Event listeners for sidebar navigation
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar navigation
    document.querySelectorAll('.sidebar-menu-link').forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.getAttribute('data-view')) {
                e.preventDefault();
                const view = this.getAttribute('data-view');
                showView(view);
            }
        });
    });
    
    // Load dashboard data on page load
    loadDashboardStats();
    loadRecentBookings();
    
    // Motor form handlers
    document.getElementById('btn-add-motor')?.addEventListener('click', openAddMotorModal);
    document.getElementById('closeMotorModal')?.addEventListener('click', closeMotorModal);
    document.getElementById('btnCancelMotor')?.addEventListener('click', closeMotorModal);
    document.getElementById('motorForm')?.addEventListener('submit', saveMotor);
});

// ===== DASHBOARD FUNCTIONS =====

function loadDashboardStats() {
    fetch('api/stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Animate numbers
                animateNumber('stat-motors', 0, data.stats.total_motors);
                animateNumber('stat-bookings', 0, data.stats.total_bookings);
                animateNumber('stat-available', 0, data.stats.available_motors);
                
                // Revenue with formatting
                const revenue = data.stats.total_revenue || 0;
                document.getElementById('stat-revenue').textContent = formatCurrency(revenue);
            }
        })
        .catch(error => console.error('Error loading stats:', error));
}

function loadRecentBookings() {
    fetch('api/bookings.php?recent=5')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                const tbody = document.getElementById('dashboard-bookings');
                tbody.innerHTML = data.data.map(booking => `
                    <tr>
                        <td>#${booking.id}</td>
                        <td>${booking.nama_lengkap}</td>
                        <td>${booking.nama_motor}</td>
                        <td>${formatDate(booking.tanggal_mulai)}</td>
                        <td>${formatCurrency(booking.total_harga)}</td>
                        <td><span class="badge ${getStatusClass(booking.status)}">${booking.status}</span></td>
                    </tr>
                `).join('');
            } else {
                document.getElementById('dashboard-bookings').innerHTML = `
                    <tr>
                        <td colspan="6" class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
                            <div class="empty-state-title">Belum Ada Booking</div>
                            <div class="empty-state-text">Booking terbaru akan muncul di sini</div>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading recent bookings:', error);
            document.getElementById('dashboard-bookings').innerHTML = `
                <tr><td colspan="6" class="empty-state">Error memuat data</td></tr>
            `;
        });
}

// ===== MOTORS FUNCTIONS =====

function loadMotors() {
    fetch('api/motors.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                const tbody = document.getElementById('motors-table');
                tbody.innerHTML = data.data.map(motor => `
                    <tr>
                        <td>
                            <img src="assets/images/${motor.foto || 'placeholder.jpg'}" 
                                 alt="${motor.nama_motor}" 
                                 class="table-img">
                        </td>
                        <td><strong>${motor.nama_motor}</strong></td>
                        <td>${motor.merk}</td>
                        <td>${formatCurrency(motor.harga_per_hari)}/hari</td>
                        <td>${motor.tahun}</td>
                        <td><span class="badge ${motor.status === 'Tersedia' ? 'available' : 'rented'}">${motor.status}</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-action edit" onclick="editMotor(${motor.id})">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn-action delete" onclick="deleteMotor(${motor.id}, '${motor.nama_motor}')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } else {
                document.getElementById('motors-table').innerHTML = `
                    <tr>
                        <td colspan="7" class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-motorcycle"></i></div>
                            <div class="empty-state-title">Belum Ada Motor</div>
                            <div class="empty-state-text">Klik tombol "Tambah Motor" untuk menambahkan motor baru</div>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading motors:', error);
            document.getElementById('motors-table').innerHTML = `
                <tr><td colspan="7" class="empty-state">Error memuat data motor</td></tr>
            `;
        });
}

function openAddMotorModal() {
    document.getElementById('motorModalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Tambah Motor Baru';
    document.getElementById('motorForm').reset();
    document.getElementById('motorId').value = '';
    document.getElementById('motorModal').style.display = 'block';
}

function closeMotorModal() {
    document.getElementById('motorModal').style.display = 'none';
    document.getElementById('motorForm').reset();
}

function saveMotor(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    const isEdit = data.id ? true : false;
    
    const url = isEdit ? 'api/motors.php?id=' + data.id : 'api/motors.php';
    const method = isEdit ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert(isEdit ? 'Motor berhasil diupdate!' : 'Motor berhasil ditambahkan!');
            closeMotorModal();
            loadMotors();
            loadDashboardStats();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error saving motor:', error);
        alert('Terjadi kesalahan saat menyimpan data');
    });
}

function editMotor(id) {
    fetch('api/motors.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const motor = data.data;
                document.getElementById('motorModalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Motor';
                document.getElementById('motorId').value = motor.id;
                document.getElementById('namaMotor').value = motor.nama_motor;
                document.getElementById('merk').value = motor.merk;
                document.getElementById('jenis').value = motor.jenis;
                document.getElementById('cc').value = motor.cc;
                document.getElementById('tahun').value = motor.tahun;
                document.getElementById('warna').value = motor.warna;
                document.getElementById('platNomor').value = motor.plat_nomor;
                document.getElementById('hargaPerHari').value = motor.harga_per_hari;
                document.getElementById('status').value = motor.status;
                document.getElementById('deskripsi').value = motor.deskripsi || '';
                document.getElementById('motorModal').style.display = 'block';
            }
        })
        .catch(error => console.error('Error loading motor:', error));
}

function deleteMotor(id, nama) {
    if (confirm(`Apakah Anda yakin ingin menghapus motor "${nama}"?`)) {
        fetch('api/motors.php?id=' + id, {
            method: 'DELETE'
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Motor berhasil dihapus!');
                loadMotors();
                loadDashboardStats();
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error deleting motor:', error);
            alert('Terjadi kesalahan saat menghapus data');
        });
    }
}

// ===== BOOKINGS FUNCTIONS =====

function loadBookings() {
    fetch('api/bookings.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                const tbody = document.getElementById('bookings-table');
                tbody.innerHTML = data.data.map(booking => `
                    <tr>
                        <td>#${booking.id}</td>
                        <td><strong>${booking.nama_lengkap}</strong></td>
                        <td>${booking.no_hp}</td>
                        <td>${booking.nama_motor}</td>
                        <td>${formatDate(booking.tanggal_mulai)}</td>
                        <td>${booking.jumlah_hari} hari</td>
                        <td><strong>${formatCurrency(booking.total_harga)}</strong></td>
                        <td><span class="badge ${getStatusClass(booking.status)}">${booking.status}</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-action view" onclick="viewBookingDetail(${booking.id})">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                <button class="btn-action delete" onclick="deleteBooking(${booking.id})">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } else {
                document.getElementById('bookings-table').innerHTML = `
                    <tr>
                        <td colspan="9" class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                            <div class="empty-state-title">Belum Ada Booking</div>
                            <div class="empty-state-text">Booking dari pelanggan akan muncul di sini</div>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading bookings:', error);
            document.getElementById('bookings-table').innerHTML = `
                <tr><td colspan="9" class="empty-state">Error memuat data booking</td></tr>
            `;
        });
}

function viewBookingDetail(id) {
    fetch('api/bookings.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const b = data.data;
                const detail = `
                    DETAIL BOOKING #${b.id}
                    
                    PELANGGAN:
                    Nama: ${b.nama_lengkap}
                    Email: ${b.email || '-'}
                    No. HP: ${b.no_hp}
                    Alamat: ${b.alamat}
                    No. KTP: ${b.no_ktp}
                    
                    MOTOR:
                    ${b.nama_motor}
                    
                    SEWA:
                    Tanggal Mulai: ${formatDate(b.tanggal_mulai)}
                    Tanggal Selesai: ${formatDate(b.tanggal_selesai)}
                    Durasi: ${b.jumlah_hari} hari
                    Total: ${formatCurrency(b.total_harga)}
                    Deposit: ${formatCurrency(b.deposit || 0)}
                    Status: ${b.status}
                    
                    Dibuat: ${formatDate(b.created_at)}
                `;
                alert(detail);
            }
        })
        .catch(error => console.error('Error loading booking detail:', error));
}

function deleteBooking(id) {
    if (confirm('Apakah Anda yakin ingin menghapus booking ini?')) {
        fetch('api/bookings.php?id=' + id, {
            method: 'DELETE'
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Booking berhasil dihapus!');
                loadBookings();
                loadDashboardStats();
                loadRecentBookings();
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error deleting booking:', error);
            alert('Terjadi kesalahan saat menghapus data');
        });
    }
}

// ===== UTILITY FUNCTIONS =====

function formatCurrency(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

function getStatusClass(status) {
    const classes = {
        'Pending': 'pending',
        'Dikonfirmasi': 'completed',
        'Selesai': 'completed',
        'Dibatalkan': 'cancelled'
    };
    return classes[status] || 'pending';
}

function animateNumber(elementId, start, end, duration = 1000) {
    const element = document.getElementById(elementId);
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
            element.textContent = end;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}
