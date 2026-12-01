// Main JavaScript - Rental Motor
// Global Configuration

const API_BASE = 'http://localhost/Lab/api';

// Utility Functions
const utils = {
    // Format currency
    formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    },

    // Format date
    formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    },

    // Get status badge class
    getStatusBadge(status) {
        const badges = {
            'Tersedia': 'badge-success',
            'Disewa': 'badge-danger',
            'Service': 'badge-warning',
            'Pending': 'badge-warning',
            'Approved': 'badge-info',
            'Ongoing': 'badge-info',
            'Completed': 'badge-success',
            'Cancelled': 'badge-danger'
        };
        return badges[status] || 'badge-info';
    },

    // Show alert
    showAlert(message, type = 'info') {
        alert(message);
    },

    // Show loading
    showLoading(element) {
        if (element) {
            element.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-3xl text-purple-600"></i><p class="mt-2 text-gray-600">Memuat data...</p></div>';
        }
    },

    // API request helper
    async apiRequest(endpoint, options = {}) {
        try {
            const response = await fetch(`${API_BASE}${endpoint}`, {
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                },
                ...options
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }
};

// Set active nav link
document.addEventListener('DOMContentLoaded', () => {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
});

// Export utils for other files
window.utils = utils;
window.API_BASE = API_BASE;
