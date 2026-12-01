<nav style="position: fixed; top: 0; left: 0; right: 0; z-index: 999999; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.3); padding: 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; min-height: 70px;">
            <a href="index.php" style="display: flex; align-items: center; text-decoration: none; margin-right: 30px;">
                <img src="assets/images/logo.png" alt="RentaLux Motor Logo" style="height: 60px; width: auto; object-fit: contain;">
            </a>
            
            <!-- Desktop Menu -->
            <div style="display: none; gap: 5px;" id="desktop-menu">
                <a href="index.php" style="color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <a href="motors.php" style="color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-motorcycle"></i> Motor
                </a>
                <a href="about.php" style="color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-info-circle"></i> Tentang
                </a>
                <a href="testimonials.php" style="color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-star"></i> Testimoni
                </a>
                <a href="promo.php" style="color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-tags"></i> Promo
                </a>
                <a href="faq.php" style="color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-question-circle"></i> FAQ
                </a>
                <a href="contact.php" style="color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-envelope"></i> Kontak
                </a>
                <a href="admin.php" style="color: #fbbf24; text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 5px; font-weight: bold;">
                    <i class="fas fa-user-shield"></i> Admin
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" style="display: block; background: none; border: none; color: white; font-size: 28px; cursor: pointer; padding: 10px;">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" style="display: none; padding-bottom: 20px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <a href="index.php" style="color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <a href="motors.php" style="color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-motorcycle"></i> Motor
                </a>
                <a href="about.php" style="color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-info-circle"></i> Tentang
                </a>
                <a href="testimonials.php" style="color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-star"></i> Testimoni
                </a>
                <a href="promo.php" style="color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-tags"></i> Promo
                </a>
                <a href="faq.php" style="color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-question-circle"></i> FAQ
                </a>
                <a href="contact.php" style="color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-envelope"></i> Kontak
                </a>
                <a href="admin.php" style="color: #fbbf24; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 8px; font-weight: bold;">
                    <i class="fas fa-user-shield"></i> Admin
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show desktop menu on larger screens
    function checkScreenSize() {
        var desktopMenu = document.getElementById('desktop-menu');
        var mobileBtn = document.getElementById('mobile-menu-btn');
        if (window.innerWidth >= 768) {
            if (desktopMenu) desktopMenu.style.display = 'flex';
            if (mobileBtn) mobileBtn.style.display = 'none';
        } else {
            if (desktopMenu) desktopMenu.style.display = 'none';
            if (mobileBtn) mobileBtn.style.display = 'block';
        }
    }
    
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
    
    // Mobile menu toggle
    var menuBtn = document.getElementById('mobile-menu-btn');
    if (menuBtn) {
        menuBtn.addEventListener('click', function() {
            var mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu) {
                if (mobileMenu.style.display === 'none' || mobileMenu.style.display === '') {
                    mobileMenu.style.display = 'block';
                } else {
                    mobileMenu.style.display = 'none';
                }
            }
        });
    }
    
    // Hover effects
    var links = document.querySelectorAll('nav a');
    links.forEach(function(link) {
        link.addEventListener('mouseenter', function() {
            this.style.background = 'rgba(255, 255, 255, 0.2)';
        });
        link.addEventListener('mouseleave', function() {
            this.style.background = 'transparent';
        });
    });
});
</script>
