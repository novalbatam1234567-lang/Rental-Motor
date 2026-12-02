<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo - RentaLux Motor</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #000; overflow-x: hidden; }
        .video-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; }
        .video-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(102,126,234,0.2), rgba(118,75,162,0.2)); z-index: -1; }
        .content-wrapper { position: relative; z-index: 1; padding-top: 100px; min-height: 100vh; padding-bottom: 60px; }
        .hero-promo { padding: 80px 20px 40px; text-align: center; }
        .hero-promo h1 { font-size: 3.5rem; font-weight: 800; color: #fff; margin-bottom: 20px; }
        .gradient-text { background: linear-gradient(135deg, #667eea, #764ba2, #f093fb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .promo-grid { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }
        .promo-card { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 2px solid rgba(251,191,36,0.3); border-radius: 25px; padding: 0; overflow: hidden; transition: all 0.3s ease; position: relative; }
        .promo-card:hover { transform: translateY(-10px); border-color: rgba(251,191,36,0.6); box-shadow: 0 20px 50px rgba(251,191,36,0.3); }
        .promo-badge { position: absolute; top: 20px; right: 20px; background: linear-gradient(135deg, #f59e0b, #fbbf24); padding: 8px 16px; border-radius: 20px; font-weight: 700; color: #000; font-size: 0.85rem; z-index: 2; }
        .promo-header { background: linear-gradient(135deg, #667eea, #764ba2); padding: 40px 30px; text-align: center; }
        .promo-title { font-size: 1.8rem; font-weight: 800; color: #fff; margin-bottom: 10px; }
        .promo-discount { font-size: 3rem; font-weight: 900; color: #fbbf24; }
        .promo-body { padding: 30px; }
        .promo-desc { color: rgba(255,255,255,0.8); font-size: 1rem; line-height: 1.7; margin-bottom: 20px; }
        .promo-period { color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 15px; }
        .promo-btn { width: 100%; background: linear-gradient(135deg, #fbbf24, #f59e0b); border: none; border-radius: 15px; padding: 15px; color: #000; font-weight: 700; cursor: pointer; transition: all 0.3s ease; }
        .promo-btn:hover { transform: scale(1.05); box-shadow: 0 10px 30px rgba(251,191,36,0.4); }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline class="video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
    
    <div class="content-wrapper">
        <?php include 'includes/navbar.php'; ?>
        
        <section class="hero-promo" data-aos="fade-down">
            <h1>Promo <span class="gradient-text">Spesial</span></h1>
            <p style="color: rgba(255,255,255,0.8); font-size: 1.2rem;">Dapatkan penawaran terbaik untuk rental motor Anda</p>
        </section>
        
        <section class="promo-grid">
            <div class="promo-card" data-aos="zoom-in">
                <span class="promo-badge"><i class="fas fa-fire"></i> HOT DEAL</span>
                <div class="promo-header">
                    <h2 class="promo-title">Promo Weekend</h2>
                    <div class="promo-discount">30% OFF</div>
                </div>
                <div class="promo-body">
                    <p class="promo-desc">
                        Nikmati diskon 30% untuk rental motor setiap Sabtu dan Minggu. 
                        Cocok untuk liburan akhir pekan Anda!
                    </p>
                    <p class="promo-period">
                        <i class="fas fa-calendar"></i> Berlaku setiap weekend
                    </p>
                    <button class="promo-btn" onclick="window.location.href='motors.php'">
                        <i class="fas fa-motorcycle"></i> Booking Sekarang
                    </button>
                </div>
            </div>
            
            <div class="promo-card" data-aos="zoom-in" data-aos-delay="100">
                <span class="promo-badge"><i class="fas fa-star"></i> BEST SELLER</span>
                <div class="promo-header">
                    <h2 class="promo-title">Paket Bulanan</h2>
                    <div class="promo-discount">50% OFF</div>
                </div>
                <div class="promo-body">
                    <p class="promo-desc">
                        Hemat hingga 50% untuk rental bulanan! Solusi ekonomis untuk kebutuhan transportasi jangka panjang.
                    </p>
                    <p class="promo-period">
                        <i class="fas fa-calendar-check"></i> Min. rental 30 hari
                    </p>
                    <button class="promo-btn" onclick="window.location.href='motors.php'">
                        <i class="fas fa-motorcycle"></i> Booking Sekarang
                    </button>
                </div>
            </div>
            
            <div class="promo-card" data-aos="zoom-in" data-aos-delay="200">
                <span class="promo-badge"><i class="fas fa-gift"></i> NEW</span>
                <div class="promo-header">
                    <h2 class="promo-title">Member Baru</h2>
                    <div class="promo-discount">20% OFF</div>
                </div>
                <div class="promo-body">
                    <p class="promo-desc">
                        Diskon 20% khusus untuk pelanggan baru! Jadilah bagian dari keluarga RentaLux Motor.
                    </p>
                    <p class="promo-period">
                        <i class="fas fa-clock"></i> Untuk rental pertama
                    </p>
                    <button class="promo-btn" onclick="window.location.href='motors.php'">
                        <i class="fas fa-motorcycle"></i> Booking Sekarang
                    </button>
                </div>
            </div>
        </section>
        
        <?php include 'includes/footer.php'; ?>
        <?php include 'includes/floating-wa.php'; ?>
    </div>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>
