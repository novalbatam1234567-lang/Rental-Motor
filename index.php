<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentaLux Motor - Premium Rental Motor Service</title>
    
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
            overflow: hidden;
            background: #000;
            height: 100vh;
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
            background: linear-gradient(135deg, rgba(0,0,0,0.7), rgba(102,126,234,0.3), rgba(118,75,162,0.3));
            z-index: -1;
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 120px;
            position: relative;
            z-index: 1;
        }
        
        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }
        
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        
        /* Left Content */
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 12px 24px;
            border-radius: 50px;
            margin-bottom: 30px;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .hero-badge i {
            color: #fbbf24;
            font-size: 1.1rem;
        }
        
        .hero-badge span {
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .hero-title {
            font-size: clamp(3rem, 7vw, 5.5rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 25px;
            letter-spacing: -0.03em;
        }
        
        .title-line-1 {
            display: block;
            color: #fff;
            animation: slideInLeft 0.8s ease backwards;
        }
        
        .title-line-2 {
            display: block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: slideInLeft 0.8s ease 0.2s backwards;
        }
        
        .title-line-3 {
            display: block;
            color: #fff;
            animation: slideInLeft 0.8s ease 0.4s backwards;
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            line-height: 1.8;
            color: rgba(255,255,255,0.8);
            margin-bottom: 40px;
            max-width: 600px;
            animation: fadeIn 1s ease 0.6s backwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* CTA Buttons */
        .cta-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 50px;
            animation: fadeIn 1s ease 0.8s backwards;
        }
        
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 40px rgba(102,126,234,0.4);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 50px rgba(102,126,234,0.6);
        }
        
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.2);
            color: #fff;
            padding: 16px 38px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.4s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.4);
            transform: translateY(-3px);
        }
        
        /* Features Mini */
        .features-mini {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            animation: fadeIn 1s ease 1s backwards;
            margin-bottom: 40px;
        }
        
        .feature-mini {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 16px;
            transition: all 0.4s ease;
        }
        
        .feature-mini:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.2);
            transform: translateY(-5px);
        }
        
        .feature-icon-mini {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .feature-icon-mini.purple {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .feature-icon-mini.green {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
        }
        
        .feature-icon-mini.orange {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
        }
        
        .feature-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }
        
        .feature-label {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
        }
        
        /* Right Side - Modern Visual */
        .hero-visual {
            position: relative;
            height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Modern Grid Pattern */
        .grid-pattern {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(102,126,234,0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(102,126,234,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
            opacity: 0.3;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        /* 3D Card Stack */
        .card-stack {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .main-card {
            position: relative;
            width: 450px;
            height: 500px;
            background: linear-gradient(135deg, rgba(102,126,234,0.15), rgba(118,75,162,0.15));
            backdrop-filter: blur(30px);
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            padding: 50px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            box-shadow: 0 30px 90px rgba(0,0,0,0.3);
            animation: float 6s ease-in-out infinite;
            z-index: 10;
        }
        
        /* Bike Image Placeholder */
        .bike-image {
            flex: 1;
            background: linear-gradient(135deg, rgba(102,126,234,0.2), rgba(240,147,251,0.2));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .bike-image::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .bike-icon-large {
            font-size: 8rem;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 10px 20px rgba(102,126,234,0.3));
            animation: bikeFloat 4s ease-in-out infinite;
        }
        
        @keyframes bikeFloat {
            0%, 100% { transform: translateY(0px) rotate(-5deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        /* Stats Row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .stat-box {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: all 0.4s ease;
            cursor: pointer;
        }
        
        .stat-box:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.3);
        }
        
        .stat-box-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }
        
        .stat-box:nth-child(1) .stat-box-icon {
            color: #43e97b;
        }
        
        .stat-box:nth-child(2) .stat-box-icon {
            color: #667eea;
        }
        
        .stat-box:nth-child(3) .stat-box-icon {
            color: #fbbf24;
        }
        
        .stat-box-value {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
            margin-bottom: 5px;
        }
        
        .stat-box-label {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
        }
        
        /* Floating Orbs */
        .floating-orb {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(102,126,234,0.3), rgba(240,147,251,0.3));
            filter: blur(40px);
            animation: floatOrb 8s ease-in-out infinite;
        }
        
        .orb-1 {
            width: 200px;
            height: 200px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .orb-2 {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }
        
        .orb-3 {
            width: 180px;
            height: 180px;
            bottom: 10%;
            left: 20%;
            animation-delay: 4s;
        }
        
        @keyframes floatOrb {
            0%, 100% {
                transform: translate(0, 0) scale(1);
                opacity: 0.3;
            }
            50% {
                transform: translate(20px, -20px) scale(1.1);
                opacity: 0.5;
            }
        }
        
        /* 3D Layer Cards Behind */
        .layer-card {
            position: absolute;
            width: 450px;
            height: 500px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 30px;
            z-index: 1;
        }
        
        .layer-1 {
            transform: rotate(-5deg) translateX(-20px) translateY(-10px);
            opacity: 0.5;
        }
        
        .layer-2 {
            transform: rotate(3deg) translateX(20px) translateY(-5px);
            opacity: 0.3;
        }
        
        /* Bottom Bar */
        .bottom-bar {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 50px;
            padding: 20px 40px;
            display: flex;
            gap: 40px;
            animation: fadeIn 1s ease 1.2s backwards;
            z-index: 100;
        }
        
        .bar-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }
        
        .bar-item i {
            font-size: 1.3rem;
            color: #667eea;
        }
        
        .bar-item span {
            font-size: 0.95rem;
            font-weight: 600;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .hero-title {
                font-size: clamp(2.5rem, 8vw, 4rem);
            }
            
            .hero-visual {
                height: 400px;
            }
            
            .main-card {
                width: 320px;
                height: 450px;
                padding: 30px;
            }
            
            .bike-icon-large {
                font-size: 5rem;
            }
            
            .stats-row {
                gap: 10px;
            }
            
            .stat-box {
                padding: 15px 10px;
            }
            
            .stat-box-icon {
                font-size: 1.5rem;
            }
            
            .stat-box-value {
                font-size: 1.5rem;
            }
            
            .layer-card {
                width: 320px;
                height: 450px;
            }
            
            .floating-orb {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 20px 60px;
            }
            
            .features-mini {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                flex-direction: column;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
                justify-content: center;
            }
            
            .bottom-bar {
                flex-direction: column;
                gap: 15px;
                padding: 20px 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <video autoplay muted loop playsinline class="video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
    
    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-grid">
                <!-- Left Content -->
                <div class="hero-left">
                    <div class="hero-badge" data-aos="fade-down">
                        <i class="fas fa-crown"></i>
                        <span>Premium Rental Service</span>
                        <i class="fas fa-star"></i>
                    </div>
                    
                    <h1 class="hero-title">
                        <span class="title-line-1">Sewa Motor</span>
                        <span class="title-line-2">Premium</span>
                        <span class="title-line-3">Jadi Mudah</span>
                    </h1>
                    
                    <p class="hero-subtitle">
                        Nikmati pengalaman berkendara yang tak terlupakan dengan armada motor berkualitas tinggi, 
                        layanan profesional 24/7, dan jaminan keamanan penuh.
                    </p>
                    
                    <div class="cta-buttons">
                        <a href="motors.php" class="btn-primary">
                            <i class="fas fa-rocket"></i>
                            <span>Jelajahi Motor</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="contact.php" class="btn-secondary">
                            <i class="fas fa-phone"></i>
                            <span>Hubungi Kami</span>
                        </a>
                    </div>
                    
                    <div class="features-mini">
                        <div class="feature-mini" data-aos="fade-up" data-aos-delay="100">
                            <div class="feature-icon-mini purple">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <div class="feature-value">100%</div>
                                <div class="feature-label">Aman</div>
                            </div>
                        </div>
                        
                        <div class="feature-mini" data-aos="fade-up" data-aos-delay="200">
                            <div class="feature-icon-mini green">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <div class="feature-value">24/7</div>
                                <div class="feature-label">Support</div>
                            </div>
                        </div>
                        
                        <div class="feature-mini" data-aos="fade-up" data-aos-delay="300">
                            <div class="feature-icon-mini orange">
                                <i class="fas fa-award"></i>
                            </div>
                            <div>
                                <div class="feature-value">Top</div>
                                <div class="feature-label">Rated</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Visual -->
                <div class="hero-visual" data-aos="fade-left">
                    <!-- Grid Pattern Background -->
                    <div class="grid-pattern"></div>
                    
                    <!-- Floating Orbs -->
                    <div class="floating-orb orb-1"></div>
                    <div class="floating-orb orb-2"></div>
                    <div class="floating-orb orb-3"></div>
                    
                    <!-- Card Stack -->
                    <div class="card-stack">
                        <!-- Layer Cards (Background) -->
                        <div class="layer-card layer-2"></div>
                        <div class="layer-card layer-1"></div>
                        
                        <!-- Main Card -->
                        <div class="main-card" data-aos="zoom-in" data-aos-delay="200">
                            <!-- Bike Image Section -->
                            <div class="bike-image">
                                <img src="assets/images/logo.png" alt="RentaLux Motor" style="max-width: 90%; max-height: 90%; object-fit: contain; filter: drop-shadow(0 10px 30px rgba(102,126,234,0.5)); animation: bikeFloat 4s ease-in-out infinite;">
                            </div>
                            
                            <!-- Stats Row -->
                            <div class="stats-row">
                                <div class="stat-box" data-aos="fade-up" data-aos-delay="300">
                                    <i class="fas fa-motorcycle stat-box-icon"></i>
                                    <div class="stat-box-value">50+</div>
                                    <div class="stat-box-label">Motor</div>
                                </div>
                                
                                <div class="stat-box" data-aos="fade-up" data-aos-delay="400">
                                    <i class="fas fa-users stat-box-icon"></i>
                                    <div class="stat-box-value">5K+</div>
                                    <div class="stat-box-label">Customer</div>
                                </div>
                                
                                <div class="stat-box" data-aos="fade-up" data-aos-delay="500">
                                    <i class="fas fa-star stat-box-icon"></i>
                                    <div class="stat-box-value">4.9</div>
                                    <div class="stat-box-label">Rating</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <div style="display: none;">
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- Floating WhatsApp -->
    <?php include 'includes/floating-wa.php'; ?>

    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            easing: 'ease-out',
            once: true,
            offset: 100
        });
    </script>
</body>
</html>
