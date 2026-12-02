<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - RentaLux Motor</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #000; overflow-x: hidden; }
        .video-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; }
        .video-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(102,126,234,0.2), rgba(118,75,162,0.2)); z-index: -1; }
        .content-wrapper { position: relative; z-index: 1; padding-top: 100px; min-height: 100vh; padding-bottom: 60px; }
        .hero-contact { padding: 80px 20px 40px; text-align: center; }
        .hero-contact h1 { font-size: 3.5rem; font-weight: 800; color: #fff; margin-bottom: 20px; }
        .gradient-text { background: linear-gradient(135deg, #667eea, #764ba2, #f093fb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .contact-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .contact-info { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 25px; padding: 40px; }
        .contact-info h2 { color: #fff; font-size: 2rem; margin-bottom: 20px; font-weight: 700; }
        .contact-item { display: flex; align-items: start; gap: 20px; margin-bottom: 30px; }
        .contact-icon { width: 60px; height: 60px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #fff; flex-shrink: 0; }
        .contact-details h3 { color: #fff; font-size: 1.1rem; margin-bottom: 5px; }
        .contact-details p { color: rgba(255,255,255,0.7); line-height: 1.6; }
        .contact-form { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 25px; padding: 40px; }
        .form-group { margin-bottom: 25px; }
        .form-label { display: block; color: #fff; font-weight: 600; margin-bottom: 10px; }
        .form-input, .form-textarea { width: 100%; padding: 15px; border: 2px solid rgba(255,255,255,0.2); border-radius: 12px; background: rgba(255,255,255,0.05); color: #fff; font-size: 1rem; transition: all 0.3s ease; }
        .form-input:focus, .form-textarea:focus { outline: none; border-color: #fbbf24; background: rgba(255,255,255,0.1); }
        .form-textarea { resize: vertical; min-height: 120px; }
        .btn-submit { width: 100%; padding: 16px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border: none; border-radius: 12px; color: #000; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(251,191,36,0.4); }
        @media (max-width: 768px) { .contact-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline class="video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
    
    <div class="content-wrapper">
        <?php include 'includes/navbar.php'; ?>
        
        <section class="hero-contact" data-aos="fade-down">
            <h1>Hubungi <span class="gradient-text">Kami</span></h1>
            <p style="color: rgba(255,255,255,0.8); font-size: 1.2rem;">Kami siap membantu Anda 24/7</p>
        </section>
        
        <section class="contact-container">
            <div class="contact-info" data-aos="fade-right">
                <h2>Informasi Kontak</h2>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Alamat</h3>
                        <p>Jl. Rental Motor Premium No. 123<br>Jakarta Selatan, DKI Jakarta 12345</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Telepon</h3>
                        <p>+62 812-3456-7890<br>+62 821-9876-5432</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Email</h3>
                        <p>info@rentalux-motor.com<br>support@rentalux-motor.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="contact-details">
                        <h3>WhatsApp</h3>
                        <p>+62 812-3456-7890<br>Aktif 24/7</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form" data-aos="fade-left">
                <h2 style="color: #fff; font-size: 2rem; margin-bottom: 25px; font-weight: 700;">Kirim Pesan</h2>
                
                <form action="#" method="POST">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" name="nama" class="form-input" placeholder="Masukkan nama Anda" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="email" class="form-input" placeholder="email@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-phone"></i> No. Telepon</label>
                        <input type="tel" name="telepon" class="form-input" placeholder="+62 812-3456-7890" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-comment"></i> Pesan</label>
                        <textarea name="pesan" class="form-textarea" placeholder="Tuliskan pesan Anda..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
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
