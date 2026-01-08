<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <meta name="description" content="Eventique - Platform perencanaan event terbaik di Indonesia. Kelola acara, vendor, dan anggaran dalam satu platform.">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #ff6b9d;
            --primary-dark: #e91e63;
            --secondary: #ff8fab;
            --accent: #ffc2d1;
            --light-bg: #f3f4f6;
            --card-bg: #ffffff;
            --glass: rgba(0, 0, 0, 0.04);
            --glass-border: rgba(0,0,0,0.06);
            --text-primary: #111827;
            --text-secondary: rgba(0, 0, 0, 0.6);
            --gradient-primary: linear-gradient(135deg, #ff6b9d 0%, #ff8fab 100%);
            --gradient-secondary: linear-gradient(135deg, #ffc2d1 0%, #ffb6c1 100%);
            --gradient-success: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: var(--light-bg);
            color: var(--text-primary);
            overflow-x: hidden;
        }
        
        /* Navbar */
        .navbar-custom {
            background: rgba(255,255,255,0.95);
            border-bottom: 1px solid var(--glass-border);
            padding: 0.45rem 0;
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar-custom.scrolled {
            background: rgba(15, 15, 26, 0.95);
            padding: 0.75rem 0;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.75rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--text-primary) !important;
        }
        
        .btn-gradient {
            background: var(--gradient-primary);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 107, 157, 0.4);
            color: white;
        }
        
        .btn-outline-custom {
            border: 2px solid var(--glass-border);
            color: var(--text-primary);
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            transition: all 0.18s ease;
            background: transparent;
        }
        
        .btn-outline-custom:hover {
            background: var(--glass);
            border-color: var(--primary);
            color: white;
        }
        
        /* Hero Section */
        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 6rem 0 3rem;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(ellipse at 30% 20%, rgba(255, 107, 157, 0.2) 0%, transparent 50%),
                        radial-gradient(ellipse at 70% 80%, rgba(255, 182, 193, 0.15) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.05;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }
        
        .hero-title span {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-subtitle {
            font-size: 1.05rem;
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            max-width: 640px;
        }
        
        .hero-image {
            position: relative;
        }
        
        .hero-card {
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 12px 30px rgba(16,24,40,0.06);
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        /* Stats */
        .stats {
            display: flex;
            gap: 3rem;
            margin-top: 3rem;
        }
        
        .stat-item h3 {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.25rem;
        }
        
        .stat-item p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        /* Features */
        .features {
            padding: 6rem 0;
            position: relative;
        }
        
        .section-label {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent);
            margin-bottom: 1rem;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .section-subtitle {
            color: var(--text-secondary);
            font-size: 1.1rem;
            max-width: 600px;
        }
        
        .feature-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2rem;
            height: 100%;
            transition: all 0.4s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 25px 50px rgba(255, 107, 157, 0.2);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .feature-icon.purple { background: var(--gradient-primary); }
        .feature-icon.pink { background: var(--gradient-secondary); }
        .feature-icon.green { background: var(--gradient-success); }
        
        .feature-card h4 {
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .feature-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.7;
        }
        
        /* Themes */
        .themes {
            padding: 6rem 0;
            background: transparent;
        }
        
        .theme-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
        }
        
        .theme-card:hover {
            transform: scale(1.03);
            border-color: var(--accent);
        }
        
        .theme-image {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }
        
        .theme-image.wedding { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); }
        .theme-image.birthday { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
        .theme-image.outdoor { background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%); }
        
        .theme-content {
            padding: 1.5rem;
        }
        
        .theme-category {
            display: inline-block;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .theme-category.wedding { background: rgba(252, 182, 159, 0.3); color: #fcb69f; }
        .theme-category.birthday { background: rgba(254, 214, 227, 0.3); color: #fed6e3; }
        .theme-category.outdoor { background: rgba(150, 230, 161, 0.3); color: #96e6a1; }
        
        /* Vendors */
        .vendors {
            padding: 6rem 0;
        }
        
        .vendor-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .vendor-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
        }
        
        .vendor-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.75rem;
        }
        
        .vendor-card h5 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .vendor-card .category {
            font-size: 0.85rem;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }
        
        .vendor-card .price {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }
        
        /* CTA */
        .cta {
            padding: 8rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-primary);
            opacity: 0.1;
        }
        
        .cta-content {
            position: relative;
            text-align: center;
        }
        
        .cta-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .cta-subtitle {
            color: var(--text-secondary);
            font-size: 1.25rem;
            margin-bottom: 2rem;
        }
        
        /* Footer */
        footer {
            background: var(--darker);
            padding: 4rem 0 2rem;
            border-top: 1px solid var(--glass-border);
        }
        
        .footer-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        
        .footer-text {
            color: var(--text-secondary);
            font-size: 0.95rem;
            max-width: 300px;
        }
        
        .footer-links h6 {
            font-weight: 600;
            margin-bottom: 1.25rem;
        }
        
        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            display: block;
            margin-bottom: 0.75rem;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary);
        }
        
        .footer-bottom {
            border-top: 1px solid var(--glass-border);
            padding-top: 2rem;
            margin-top: 3rem;
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .stats {
                gap: 1.5rem;
            }
            
            .stat-item h3 {
                font-size: 1.75rem;
            }
            
            .section-title {
                font-size: 1.75rem;
            }
            
            .cta-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url(); ?>">
            <img src="<?= base_url('logoeve.png'); ?>" alt="Eventique" style="height:40px; width:auto; vertical-align:middle;">
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border-color: rgba(255,255,255,0.2);">
            <i class="bi bi-list text-white" style="font-size: 1.5rem;"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#features">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#themes">Tema</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#vendors">Vendor</a>
                </li>
            </ul>
            
            <div class="d-flex gap-2">
                <a href="<?= base_url('auth/login'); ?>" class="btn btn-outline-custom">Masuk</a>
                <a href="<?= base_url('auth/register'); ?>" class="btn btn-gradient">Daftar Gratis</a>
                <a href="<?= base_url('auth/register') . '?next=' . urlencode('vendor/apply'); ?>" class="btn btn-outline-custom">Daftar Vendor</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="hero-title">
                    Wujudkan Event <span>Impianmu</span> dengan Mudah
                </h1>
                <p class="hero-subtitle">
                    Platform all-in-one untuk merencanakan event sempurna. Kelola vendor, anggaran, dan checklist dalam satu tempat.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= base_url('auth/register'); ?>" class="btn btn-gradient btn-lg">
                        <i class="bi bi-rocket-takeoff me-2"></i>Mulai Sekarang
                    </a>
                    <a href="<?= base_url('auth/register') . '?next=' . urlencode('vendor/apply'); ?>" class="btn btn-outline-custom btn-lg">
                        <i class="bi bi-shop me-2"></i>Daftar sebagai Vendor
                    </a>
                    <a href="#features" class="btn btn-outline-custom btn-lg">
                        <i class="bi bi-play-circle me-2"></i>Pelajari Lebih
                    </a>
                </div>
                
                <div class="stats">
                    <div class="stat-item">
                        <h3>500+</h3>
                        <p>Event Sukses</p>
                    </div>
                    <div class="stat-item">
                        <h3>100+</h3>
                        <p>Vendor Partner</p>
                    </div>
                    <div class="stat-item">
                        <h3>4.9★</h3>
                        <p>User Rating</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <div class="hero-image">
                    <div class="hero-card floating">
                        <div class="d-flex align-items-center mb-4">
                            <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--gradient-primary); display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-calendar-check text-white" style="font-size: 1.5rem;"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0">Pernikahan Ratu & Andi</h5>
                                <small class="text-muted">14 Desember 2025</small>
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div style="background: rgba(102, 126, 234, 0.1); border-radius: 12px; padding: 1rem; text-align: center;">
                                    <i class="bi bi-wallet2" style="color: var(--primary); font-size: 1.5rem;"></i>
                                    <p class="mb-0 mt-2 small">Anggaran</p>
                                    <strong>Rp 70jt</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background: rgba(56, 239, 125, 0.1); border-radius: 12px; padding: 1rem; text-align: center;">
                                    <i class="bi bi-check2-all" style="color: #38ef7d; font-size: 1.5rem;"></i>
                                    <p class="mb-0 mt-2 small">Progress</p>
                                    <strong>85%</strong>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between" style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 1rem;">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-shop me-2" style="color: var(--accent);"></i>
                                <span>3 Vendor Aktif</span>
                            </div>
                            <span class="badge" style="background: var(--gradient-success);">On Track</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="features" id="features">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <p class="section-label">Kenapa Eventique?</p>
            <h2 class="section-title">Semua yang Kamu Butuhkan</h2>
            <p class="section-subtitle mx-auto">Fitur lengkap untuk membantu kamu merencanakan event sempurna tanpa ribet.</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon purple">
                        <i class="bi bi-calendar-plus"></i>
                    </div>
                    <h4>Manajemen Event</h4>
                    <p>Buat dan kelola berbagai event dengan mudah. Atur tanggal, tema, lokasi, dan detail lainnya dalam satu dashboard.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon pink">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h4>Kontrol Anggaran</h4>
                    <p>Pantau estimasi dan realisasi biaya secara real-time. Lihat sisa anggaran dan vendor yang sesuai budget.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon green">
                        <i class="bi bi-shop"></i>
                    </div>
                    <h4>Direktori Vendor</h4>
                    <p>Temukan vendor terverifikasi untuk berbagai kebutuhan: dekorasi, catering, dokumentasi, dan lainnya.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-card">
                    <div class="feature-icon green">
                        <i class="bi bi-check2-square"></i>
                    </div>
                    <h4>Checklist Otomatis</h4>
                    <p>Dapatkan checklist persiapan otomatis saat memilih vendor. Tandai progress dan pantau sampai hari-H.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-card">
                    <div class="feature-icon pink">
                        <i class="bi bi-palette"></i>
                    </div>
                    <h4>Inspirasi Tema</h4>
                    <p>Jelajahi berbagai tema event untuk inspirasimu. Dari wedding elegant hingga garden party casual.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <div class="feature-card">
                    <div class="feature-icon purple">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4>Dashboard Analytics</h4>
                    <p>Lihat progress event, statistik vendor, dan overview anggaran dalam tampilan visual yang mudah dipahami.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Themes -->
<section class="themes" id="themes">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <p class="section-label">Inspirasi</p>
            <h2 class="section-title">Tema Populer</h2>
            <p class="section-subtitle mx-auto">Temukan tema event yang sesuai dengan gaya dan preferensimu.</p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($temas)): ?>
                <?php foreach ($temas as $i => $tema): ?>
                    <?php 
                    $classes = array('wedding', 'birthday', 'outdoor');
                    $class = $classes[$i % 3];
                    ?>
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= ($i + 1) * 100; ?>">
                        <div class="theme-card">
                            <div class="theme-image <?= $class; ?>">
                                <?php if ($class == 'wedding'): ?>
                                    💒
                                <?php elseif ($class == 'birthday'): ?>
                                    🎂
                                <?php else: ?>
                                    🌿
                                <?php endif; ?>
                            </div>
                            <div class="theme-content">
                                <span class="theme-category <?= $class; ?>"><?= htmlspecialchars($tema->kategori); ?></span>
                                <h5><?= htmlspecialchars($tema->nama_tema); ?></h5>
                                <p class="text-muted small"><?= $tema->deskripsi ? htmlspecialchars($tema->deskripsi) : 'Tema indah untuk event spesialmu'; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="theme-card">
                        <div class="theme-image wedding">💒</div>
                        <div class="theme-content">
                            <span class="theme-category wedding">Wedding</span>
                            <h5>Elegant Rose Gold</h5>
                            <p class="text-muted small">Tema modern pink pastel dan rose gold</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="theme-card">
                        <div class="theme-image birthday">🎂</div>
                        <div class="theme-content">
                            <span class="theme-category birthday">Birthday</span>
                            <h5>Minimalist Birthday</h5>
                            <p class="text-muted small">Dekorasi simple dan elegan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="theme-card">
                        <div class="theme-image outdoor">🌿</div>
                        <div class="theme-content">
                            <span class="theme-category outdoor">Outdoor</span>
                            <h5>Garden Party</h5>
                            <p class="text-muted small">Tema hijau alami untuk acara luar ruangan</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Vendors -->
<section class="vendors" id="vendors">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <p class="section-label">Partner Terpercaya</p>
            <h2 class="section-title">Vendor Terverifikasi</h2>
            <p class="section-subtitle mx-auto">Kerjasama dengan vendor profesional untuk hasil terbaik.</p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($vendors)): ?>
                <?php foreach (array_slice($vendors, 0, 4) as $i => $vendor): ?>
                    <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="<?= ($i + 1) * 100; ?>">
                        <div class="vendor-card">
                            <div class="vendor-icon">
                                <?php 
                                $icons = array(
                                    'Fotografi' => 'bi-camera',
                                    'Dekorasi' => 'bi-flower1',
                                    'Catering' => 'bi-cup-hot',
                                    'Dokumentasi' => 'bi-camera-video'
                                );
                                $icon = isset($icons[$vendor->kategori_layanan]) ? $icons[$vendor->kategori_layanan] : 'bi-shop';
                                ?>
                                <i class="bi <?= $icon; ?>"></i>
                            </div>
                            <h5><?= htmlspecialchars($vendor->nama_usaha); ?></h5>
                            <p class="category"><?= $vendor->kategori_layanan ?: 'Vendor'; ?></p>
                            <p class="price">Mulai Rp <?= number_format($vendor->harga_minimal, 0, ',', '.'); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="vendor-card">
                        <div class="vendor-icon"><i class="bi bi-camera"></i></div>
                        <h5>Fotografi Abadi</h5>
                        <p class="category">Fotografi</p>
                        <p class="price">Mulai Rp 800.000</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="vendor-card">
                        <div class="vendor-icon"><i class="bi bi-flower1"></i></div>
                        <h5>Dekor Indah</h5>
                        <p class="category">Dekorasi</p>
                        <p class="price">Mulai Rp 5.000.000</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="vendor-card">
                        <div class="vendor-icon"><i class="bi bi-cup-hot"></i></div>
                        <h5>Catering Lezat</h5>
                        <p class="category">Catering</p>
                        <p class="price">Mulai Rp 3.000.000</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="vendor-card">
                        <div class="vendor-icon"><i class="bi bi-music-note-beamed"></i></div>
                        <h5>Sound Master</h5>
                        <p class="category">Sound System</p>
                        <p class="price">Mulai Rp 1.500.000</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <div class="cta-content" data-aos="zoom-in">
            <h2 class="cta-title">Siap Merencanakan Event Impianmu?</h2>
            <p class="cta-subtitle">Daftar gratis dan mulai rencanakan event sempurna bersama Eventique.</p>
            <a href="<?= base_url('auth/register'); ?>" class="btn btn-gradient btn-lg">
                <i class="bi bi-rocket-takeoff me-2"></i>Daftar Gratis Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="footer-brand">
                    <i class="bi bi-calendar-heart me-2"></i>Eventique
                </div>
                <p class="footer-text">Platform perencanaan event terbaik di Indonesia. Wujudkan event impianmu dengan mudah dan terpercaya.</p>
            </div>
            
            <div class="col-lg-2 col-6 footer-links mb-4">
                <h6>Platform</h6>
                <a href="#features">Fitur</a>
                <a href="#themes">Tema</a>
                <a href="#vendors">Vendor</a>
            </div>
            
            <div class="col-lg-2 col-6 footer-links mb-4">
                <h6>Akun</h6>
                <a href="<?= base_url('auth/login'); ?>">Masuk</a>
                <a href="<?= base_url('auth/register'); ?>">Daftar</a>
            </div>
            
            <div class="col-lg-4 footer-links mb-4">
                <h6>Kontak Kami</h6>
                <a href="#"><i class="bi bi-envelope me-2"></i>hello@eventique.id</a>
                <a href="#"><i class="bi bi-telephone me-2"></i>+62 812 3456 7890</a>
                <a href="#"><i class="bi bi-geo-alt me-2"></i>Jakarta, Indonesia</a>
            </div>
        </div>
        
        <div class="footer-bottom">
            &copy; <?= date('Y'); ?> Eventique. All rights reserved.
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar-custom');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
</body>
</html>
