<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - RentaLux Motor</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #000; overflow-x: hidden; }
        .video-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; }
        .video-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(102,126,234,0.2), rgba(118,75,162,0.2)); z-index: -1; }
        .content-wrapper { position: relative; z-index: 1; padding-top: 100px; min-height: 100vh; padding-bottom: 60px; }
        .hero-faq { padding: 80px 20px 40px; text-align: center; }
        .hero-faq h1 { font-size: 3.5rem; font-weight: 800; color: #fff; margin-bottom: 20px; }
        .gradient-text { background: linear-gradient(135deg, #667eea, #764ba2, #f093fb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .faq-container { max-width: 900px; margin: 0 auto; padding: 0 20px; }
        .faq-item { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; margin-bottom: 20px; overflow: hidden; transition: all 0.3s ease; }
        .faq-item:hover { border-color: rgba(251,191,36,0.5); }
        .faq-question { padding: 25px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; color: #fff; font-weight: 600; font-size: 1.1rem; }
        .faq-question:hover { background: rgba(255,255,255,0.03); }
        .faq-icon { width: 35px; height: 35px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: transform 0.3s ease; }
        .faq-icon.active { transform: rotate(180deg); }
        .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.3s ease, padding 0.3s ease; }
        .faq-answer.active { max-height: 500px; padding: 0 25px 25px; }
        .faq-answer p { color: rgba(255,255,255,0.8); line-height: 1.7; }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline class="video-bg">
        <source src="assets/videos/Background1.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
    
    <div class="content-wrapper">
        <?php include 'includes/navbar.php'; ?>
        
        <section class="hero-faq" data-aos="fade-down">
            <h1>Pertanyaan <span class="gradient-text">Umum</span></h1>
            <p style="color: rgba(255,255,255,0.8); font-size: 1.2rem;">Temukan jawaban untuk pertanyaan Anda</p>
        </section>
        
        <section class="faq-container">
            <div class="faq-item" data-aos="fade-up">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana cara booking motor?</span>
                    <div class="faq-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
                <div class="faq-answer">
                    <p>Anda dapat booking motor melalui website kami dengan memilih motor yang diinginkan, 
                    mengisi formulir booking, dan melakukan pembayaran. Atau hubungi kami melalui WhatsApp 
                    untuk bantuan lebih lanjut.</p>
                </div>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Apa saja syarat rental motor?</span>
                    <div class="faq-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
                <div class="faq-answer">
                    <p>Syarat rental motor: (1) KTP asli, (2) SIM C yang masih berlaku, (3) Minimal usia 17 tahun, 
                    (4) Deposit sesuai ketentuan. Untuk lebih detail silakan hubungi customer service kami.</p>
                </div>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Apakah motor sudah termasuk bensin?</span>
                    <div class="faq-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
                <div class="faq-answer">
                    <p>Motor diserahkan dalam kondisi tangki penuh. Saat pengembalian, motor harus dikembalikan 
                    dengan kondisi tangki penuh juga. Jika tidak, akan dikenakan biaya sesuai ketentuan.</p>
                </div>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana jika motor mengalami kerusakan?</span>
                    <div class="faq-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
                <div class="faq-answer">
                    <p>Semua motor kami sudah diasuransikan. Jika terjadi kerusakan atau kecelakaan, segera 
                    hubungi customer service kami. Kami akan membantu proses klaim asuransi sesuai dengan 
                    ketentuan yang berlaku.</p>
                </div>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Apakah bisa rental jangka panjang?</span>
                    <div class="faq-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
                <div class="faq-answer">
                    <p>Ya, kami menyediakan paket rental jangka panjang dengan harga spesial. 
                    Untuk rental mingguan atau bulanan, Anda bisa mendapatkan diskon hingga 50%. 
                    Hubungi kami untuk detail lebih lanjut.</p>
                </div>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana cara pembayaran?</span>
                    <div class="faq-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
                <div class="faq-answer">
                    <p>Kami menerima pembayaran melalui transfer bank (BCA, Mandiri, BRI, BNI), 
                    e-wallet (GoPay, OVO, DANA, ShopeePay), QRIS, dan tunai. 
                    Pembayaran harus dilakukan sebelum motor diserahkan.</p>
                </div>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Apakah ada biaya tambahan?</span>
                    <div class="faq-icon"><i class="fas fa-chevron-down"></i></div>
                </div>
                <div class="faq-answer">
                    <p>Harga rental sudah termasuk helm dan jas hujan. Biaya tambahan mungkin dikenakan 
                    untuk keterlambatan pengembalian, kerusakan motor, atau pelanggaran lalu lintas 
                    yang terjadi selama masa rental.</p>
                </div>
            </div>
        </section>
        
        <?php include 'includes/footer.php'; ?>
        <?php include 'includes/floating-wa.php'; ?>
    </div>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
        
        function toggleFaq(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('.faq-icon');
            const allAnswers = document.querySelectorAll('.faq-answer');
            const allIcons = document.querySelectorAll('.faq-icon');
            
            // Close all other FAQs
            allAnswers.forEach(item => {
                if (item !== answer) {
                    item.classList.remove('active');
                }
            });
            
            allIcons.forEach(item => {
                if (item !== icon) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle current FAQ
            answer.classList.toggle('active');
            icon.classList.toggle('active');
        }
    </script>
</body>
</html>
