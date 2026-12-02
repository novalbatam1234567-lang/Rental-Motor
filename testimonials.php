<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimoni - RentaLux Motor</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #000;
            overflow-x: hidden;
        }
        
        .video-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }
        
        .video-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(102,126,234,0.2), rgba(118,75,162,0.2));
            z-index: -1;
        }
        
        .content-wrapper {
            position: relative;
            z-index: 1;
            padding-top: 100px;
            min-height: 100vh;
            padding-bottom: 60px;
        }
        
        .hero-testi {
            padding: 80px 20px 40px;
            text-align: center;
        }
        
        .hero-testi h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 20px;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .testi-grid {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .testi-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 25px;
            padding: 35px;
            transition: all 0.3s ease;
        }
        
        .testi-card:hover {
            transform: translateY(-10px);
            border-color: rgba(251,191,36,0.5);
            background: rgba(255,255,255,0.08);
        }
        
        .testi-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .testi-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #fff;
            font-weight: 700;
        }
        
        .testi-info h3 {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .testi-rating {
            color: #fbbf24;
        }
        
        .testi-content {
            color: rgba(255,255,255,0.8);
            line-height: 1.7;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline class="video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
    
    <div class="content-wrapper">
        <?php include 'includes/navbar.php'; ?>
        
        <section class="hero-testi" data-aos="fade-down">
            <h1>Testimoni <span class="gradient-text">Pelanggan</span></h1>
            <p style="color: rgba(255,255,255,0.8); font-size: 1.2rem;">Apa kata mereka tentang layanan kami</p>
        </section>
        
        <section class="testi-grid">
            <div class="testi-card" data-aos="fade-up">
                <div class="testi-header">
                    <div class="testi-avatar">B</div>
                    <div class="testi-info">
                        <h3>Budi Santoso</h3>
                        <div class="testi-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="testi-content">
                    "Layanan sangat memuaskan! Motor dalam kondisi prima dan pelayanan ramah. 
                    Sangat recommended untuk yang butuh rental motor premium."
                </p>
            </div>
            
            <div class="testi-card" data-aos="fade-up" data-aos-delay="100">
                <div class="testi-header">
                    <div class="testi-avatar">S</div>
                    <div class="testi-info">
                        <h3>Siti Aminah</h3>
                        <div class="testi-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="testi-content">
                    "Proses booking mudah dan cepat. Motor bersih dan terawat. 
                    Harga juga sangat terjangkau. Pasti saya akan kembali lagi!"
                </p>
            </div>
            
            <div class="testi-card" data-aos="fade-up" data-aos-delay="200">
                <div class="testi-header">
                    <div class="testi-avatar">A</div>
                    <div class="testi-info">
                        <h3>Andi Pratama</h3>
                        <div class="testi-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
                <p class="testi-content">
                    "Customer service responsif 24/7. Ketika ada kendala langsung ditangani dengan baik. 
                    Profesional banget!"
                </p>
            </div>
            
            <div class="testi-card" data-aos="fade-up" data-aos-delay="300">
                <div class="testi-header">
                    <div class="testi-avatar">D</div>
                    <div class="testi-info">
                        <h3>Dewi Lestari</h3>
                        <div class="testi-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="testi-content">
                    "Koleksi motornya lengkap dan semua masih baru. 
                    Proses rental dan pengembalian sangat mudah. Top service!"
                </p>
            </div>
            
            <div class="testi-card" data-aos="fade-up" data-aos-delay="400">
                <div class="testi-header">
                    <div class="testi-avatar">R</div>
                    <div class="testi-info">
                        <h3>Rizky Maulana</h3>
                        <div class="testi-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="testi-content">
                    "Sudah beberapa kali rental disini, selalu puas! 
                    Motor terawat, harga bersahabat, dan staffnya ramah."
                </p>
            </div>
            
            <div class="testi-card" data-aos="fade-up" data-aos-delay="500">
                <div class="testi-header">
                    <div class="testi-avatar">L</div>
                    <div class="testi-info">
                        <h3>Linda Wijaya</h3>
                        <div class="testi-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="testi-content">
                    "Pengalaman rental terbaik! Proses cepat, motor keren, 
                    dan ada asuransi jadi tenang. Highly recommended!"
                </p>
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
