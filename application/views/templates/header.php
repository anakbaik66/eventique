<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Eventique'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- JavaScript Variables -->
    <script>
        const BASE_URL = '<?= base_url(); ?>';
    </script>
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #ff6b9d 0%, #ff8fab 100%);
            --primary-green-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --secondary-gradient: linear-gradient(135deg, #ffc2d1 0%, #ffb6c1 100%);
            --light-bg: #f3f4f6;
            --card-bg: #ffffff;
            --glass-bg: rgba(0, 0, 0, 0.04);
            --text-primary: #111827;
            --text-secondary: rgba(0, 0, 0, 0.6);
            --accent-pink: #ff6b9d;
            --accent-rose: #ffc2d1;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: var(--light-bg);
            color: var(--text-primary);
            min-height: 100vh;
        }
        
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: none;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            padding: 0.25rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .navbar-brand img {
            height: 40px;
            width: auto;
            border-radius: 6px;
            vertical-align: middle;
            display: block;
        }
        
        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.4rem 0.8rem !important;
            border-radius: 6px;
            margin: 0 0.15rem;
            font-size: 0.9rem;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--text-primary) !important;
            background: var(--glass-bg);
        }
        
        .btn-gradient {
            background: var(--primary-gradient);
            border: none;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.4);
            color: white;
        }

        /* Improved button styles for light background */
        .btn-primary-custom {
            background: var(--primary-gradient);
            color: #fff;
            border: 1px solid rgba(214,51,108,0.12);
            padding: 0.55rem 1.25rem;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 12px 30px rgba(214,51,108,0.14);
        }
        
        /* Form Input Styles - Fix text visibility */
        .form-control, .form-select {
            background-color: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 0.75rem;
            color: var(--text-primary) !important;
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: var(--accent-pink);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.25);
            color: var(--text-primary) !important;
        }
        
        .form-control::placeholder {
            color: var(--text-secondary) !important;
            opacity: 0.7;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        /* Input Group Styles */
        .input-group-text {
            background: var(--glass-bg);
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-right: none;
            color: var(--text-primary);
        }
        
        /* Textarea specific */
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        /* Event Cards */
        .event-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }
        
        .detail-item {
            display: flex;
            align-items: center;
        }
        
        /* Progress Bar Enhancements */
        .progress-header h6 {
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .progress-container .progress {
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .progress-bar-success {
            background: var(--primary-green-gradient) !important;
        }
        
        .event-progress .progress {
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        /* Badge Styles */
        .badge {
            font-size: 0.75rem;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
        }
        
        .badge-gradient {
            background: var(--primary-gradient);
            color: white;
        }
        
        .badge-success-custom {
            background: var(--primary-green-gradient);
            color: white;
        }
        
        .badge-warning-custom {
            background: linear-gradient(135deg, #ffc107 0%, #ff8fab 100%);
            color: white;
        }
        
        .badge-danger {
            background: linear-gradient(135deg, #dc3545 0%, #f5576c 100%);
            color: white;
        }
        }

        .btn-primary-green {
            /* align green variant to pink primary so all primaries are pink */
            background: var(--primary-gradient);
            color: #fff;
            border: 1px solid rgba(214,51,108,0.12);
            padding: 0.55rem 1.25rem;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 12px 30px rgba(214,51,108,0.14);
        }

        .btn-outline-custom {
            background: transparent;
            color: var(--text-primary);
            border: 1px solid rgba(0,0,0,0.08);
            padding: 0.45rem 1rem;
            border-radius: 10px;
        }

        .btn-outline-custom:hover {
            background: rgba(0,0,0,0.02);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16,24,40,0.06);
        }

        /* Ensure Bootstrap outline-light is visible on white background */
        .btn-outline-light {
            color: var(--text-primary) !important;
            border: 1px solid rgba(0,0,0,0.08);
            background: transparent;
        }

        .btn-outline-light:hover {
            background: rgba(0,0,0,0.02);
        }
        
        .card-glass {
            background: var(--card-bg);
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 12px;
            transition: all 0.18s ease;
            box-shadow: 0 6px 18px rgba(16,24,40,0.06);
        }
        
        .card-glass:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 107, 157, 0.5);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .stat-card {
            background: var(--primary-gradient);
            border-radius: 16px;
            padding: 1.5rem;
            color: white;
        }
        
        .stat-card.secondary {
            background: var(--secondary-gradient);
        }
        
        .form-control, .form-select {
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            color: var(--text-primary);
            border-radius: 8px;
            padding: 0.6rem 0.9rem;
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--accent-pink);
            color: white;
            box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.2);
        }
        
        .form-control::placeholder {
            color: var(--text-secondary);
        }
        
        .form-select option {
            background: #fff;
            color: var(--text-primary);
        }
        
        .table-custom {
            color: var(--text-primary);
        }
        
        .table-custom thead {
            background: var(--glass-bg);
        }
        
        .table-custom th, .table-custom td {
            border-color: rgba(255, 255, 255, 0.1);
            padding: 1rem;
        }
        
        .badge-gradient {
            background: var(--primary-gradient);
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        
        .badge-success-custom {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .badge-warning-custom {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: var(--text-secondary);
        }
        
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
        }
        
        .alert-success-custom {
            background: linear-gradient(135deg, rgba(17, 153, 142, 0.2) 0%, rgba(56, 239, 125, 0.2) 100%);
            color: #38ef7d;
            border-left: 4px solid #38ef7d;
        }
        
        .alert-danger-custom {
            background: linear-gradient(135deg, rgba(240, 147, 251, 0.2) 0%, rgba(245, 87, 108, 0.2) 100%);
            color: #f5576c;
            border-left: 4px solid #f5576c;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-name {
            color: var(--text-primary);
            font-weight: 600;
        }

        /* Utility: stronger text for calls-to-action */
        .text-contrast {
            color: var(--text-primary);
            font-weight: 600;
        }

        .lead-contrast {
            color: rgba(0,0,0,0.72);
            font-size: 1.05rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('dashboard'); ?>">
            <img src="<?= base_url('logoeve.png'); ?>" alt="Eventique logo">
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php $role = isset($user['peran']) ? $user['peran'] : '' ; ?>
                
                <!-- Admin Menu -->
                <?php if ($role == 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'admin' && ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'index') ? 'active' : ''; ?>" href="<?= base_url('admin'); ?>">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'vendors' ? 'active' : ''; ?>" href="<?= base_url('admin/vendors'); ?>">
                        <i class="bi bi-shop me-1"></i> Kelola Vendor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'vendor_request' && $this->uri->segment(2) == 'manage_requests' ? 'active' : ''; ?>" href="<?= base_url('vendor_request/manage_requests'); ?>">
                        <i class="bi bi-clipboard-check me-1"></i> Kelola Request
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'gallery' && $this->uri->segment(2) == 'manage' ? 'active' : ''; ?>" href="<?= base_url('gallery/manage'); ?>">
                        <i class="bi bi-images me-1"></i> Kelola Gallery
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'customers' ? 'active' : ''; ?>" href="<?= base_url('admin/customers'); ?>">
                        <i class="bi bi-people me-1"></i> Kelola Customer
                    </a>
                </li>
                <?php endif; ?>
                
                <!-- Customer Menu -->
                <?php if ($role == 'user'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'customer_dashboard' ? 'active' : ''; ?>" href="<?= base_url('customer_dashboard'); ?>">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'event' ? 'active' : ''; ?>" href="<?= base_url('event'); ?>">
                        <i class="bi bi-calendar-plus me-1"></i> Event Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'budget' ? 'active' : ''; ?>" href="<?= base_url('budget'); ?>">
                        <i class="bi bi-wallet2 me-1"></i> Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'vendor' ? 'active' : ''; ?>" href="<?= base_url('vendor'); ?>">
                        <i class="bi bi-shop me-1"></i> Cari Vendor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'vendor_request' ? 'active' : ''; ?>" href="<?= base_url('vendor_request/my_requests'); ?>">
                        <i class="bi bi-send me-1"></i> Request Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'gallery' ? 'active' : ''; ?>" href="<?= base_url('gallery'); ?>">
                        <i class="bi bi-images me-1"></i> Gallery Inspirasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'review' ? 'active' : ''; ?>" href="<?= base_url('review/my_reviews'); ?>">
                        <i class="bi bi-star me-1"></i> Review Saya
                    </a>
                </li>
                <?php endif; ?>

                <!-- Vendor Menu -->
                <?php if ($role == 'vendor'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'vendor_dashboard' && ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'index') ? 'active' : ''; ?>" href="<?= base_url('vendor_dashboard'); ?>">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'vendor_request' && $this->uri->segment(2) == 'vendor_requests' ? 'active' : ''; ?>" href="<?= base_url('vendor_request/vendor_requests'); ?>">
                        <i class="bi bi-inbox me-1"></i> Request Masuk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'gallery' ? 'active' : ''; ?>" href="<?= base_url('gallery'); ?>">
                        <i class="bi bi-images me-1"></i> Gallery Inspirasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'review' && $this->uri->segment(2) == 'vendor_reviews' ? 'active' : ''; ?>" href="<?= base_url('review/vendor_reviews'); ?>">
                        <i class="bi bi-star me-1"></i> Review Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == 'vendor_dashboard' && $this->uri->segment(2) == 'profile' ? 'active' : ''; ?>" href="<?= base_url('vendor_dashboard/profile'); ?>">
                        <i class="bi bi-person-gear me-1"></i> Profil
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <div class="user-menu">
                <span class="user-name">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= isset($user['nama']) ? $user['nama'] : 'User'; ?>
                    <?php if (isset($user['peran'])): ?>
                        <span class="badge badge-gradient ms-2" style="font-size:0.75rem; text-transform:capitalize; padding:0.25rem 0.6rem;"><?= htmlspecialchars($user['peran']); ?></span>
                    <?php endif; ?>
                </span>
                <a href="<?= base_url('auth/logout'); ?>" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container" style="padding-top: 80px; padding-bottom: 50px;">

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-custom alert-success-custom mb-4">
            <i class="bi bi-check-circle me-2"></i>
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-custom alert-danger-custom mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>
