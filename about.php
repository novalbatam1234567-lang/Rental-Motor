<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - RentaLux Motor</title>
    
    <!-- CSS -->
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
        
        /* Video Background */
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
        }
        
        .hero-about {
            padding: 80px 20px;
            text-align: center;
        }
        
        .hero-about h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 20px;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-about p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.8);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .about-section {
            max-width: 1200px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }
        
        .about-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 30px;
            padding: 50px;
            margin-bottom: 30px;
        }
        
        .about-card h2 {
            font-size: 2.2rem;
            color: #fff;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .about-card p {
            color: rgba(255,255,255,0.8);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .feature-item {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateY(-10px);
            border-color: rgba(251,191,36,0.5);
            background: rgba(255,255,255,0.08);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #fff;
            margin: 0 auto 20px;
        }
        
        .feature-item h3 {
            font-size: 1.4rem;
            color: #fff;
            margin-bottom: 10px;
        }
        
        .feature-item p {
            color: rgba(255,255,255,0.7);
            font-size: 1rem;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <video autoplay muted loop playsinline class="video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    
    <div class="video-overlay"></div>
    
    <div class="content-wrapper">
        <!-- Navbar -->
        <?php include 'includes/navbar.php'; ?>
        
        <!-- Hero -->
        <section class="hero-about" data-aos="fade-down">
            <h1>Tentang <span class="gradient-text">RentaLux Motor</span></h1>
            <p>Layanan rental motor premium terpercaya di Indonesia</p>
        </section>
        
        <!-- About Content -->
        <section class="about-section">
            <div class="about-card" data-aos="fade-up">
                <h2><i class="fas fa-building" style="color: #fbbf24;"></i> Tentang Perusahaan</h2>
                <p>
                    RentaLux Motor adalah perusahaan penyewaan motor premium yang telah berpengalaman lebih dari 10 tahun 
                    dalam memberikan layanan terbaik kepada pelanggan. Kami berkomitmen untuk menyediakan armada motor 
                    berkualitas tinggi dengan harga yang kompetitif.
                </p>
                <p>
                    Dengan lebih dari 50+ unit motor premium dari berbagai merek ternama, kami siap melayani kebutuhan 
                    transportasi Anda dengan profesional dan ramah. Tim kami yang berpengalaman akan memastikan pengalaman 
                    rental Anda berjalan lancar dan memuaskan.
                </p>
            </div>
            
            <div class="about-card" data-aos="fade-up" data-aos-delay="100">
                <h2><i class="fas fa-bullseye" style="color: #667eea;"></i> Visi & Misi</h2>
                <p><strong>Visi:</strong></p>
                <p>Menjadi penyedia layanan rental motor premium terdepan dan terpercaya di Indonesia.</p>
                
                <p style="margin-top: 20px;"><strong>Misi:</strong></p>
                <p>
                    • Menyediakan armada motor berkualitas tinggi dan terawat<br>
                    • Memberikan layanan profesional dan responsif 24/7<br>
                    • Menawarkan harga kompetitif dengan nilai terbaik<br>
                    • Membangun kepercayaan jangka panjang dengan pelanggan
                </p>
            </div>
            
            <!-- Features -->
            <div class="features-grid">
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Aman & Terpercaya</h3>
                    <p>Semua motor diasuransikan dan dilengkapi dengan sistem keamanan terbaik</p>
                </div>
                
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Terawat Berkala</h3>
                    <p>Perawatan rutin dan pengecekan kondisi motor sebelum disewakan</p>
                </div>
                
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Support 24/7</h3>
                    <p>Tim customer service siap membantu Anda kapan saja</p>
                </div>
                
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="500">
                    <div class="feature-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3>Harga Terbaik</h3>
                    <p>Harga kompetitif dengan promo menarik setiap bulannya</p>
                </div>
            </div>
        </section>
        
        <!-- Footer -->
        <?php include 'includes/footer.php'; ?>
        
        <!-- Floating WhatsApp -->
        <?php include 'includes/floating-wa.php'; ?>
    </div>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
</body>
</html>
