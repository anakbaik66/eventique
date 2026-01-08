<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Registrasi - Eventique'; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        body {
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        
        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }
        
        .auth-card {
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 16px;
            padding: 2.2rem;
            box-shadow: 0 12px 30px rgba(16,24,40,0.06);
        }
        
        .auth-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .auth-logo h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fab 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .auth-logo p {
            color: rgba(0,0,0,0.6);
            margin-top: 0.5rem;
        }
        
        .form-label {
            color: rgba(0,0,0,0.8);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            color: #111827;
            border-radius: 10px;
            padding: 0.75rem 0.9rem;
            transition: all 0.18s ease;
        }
        
        .form-control:focus {
            background: #fff;
            border-color: #ff6b9d;
            color: #111827;
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.08);
        }
        
        .form-control::placeholder {
            color: rgba(0,0,0,0.36);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fab 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.9rem;
            border-radius: 10px;
            width: 100%;
            transition: all 0.18s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 107, 157, 0.4);
            color: white;
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 1rem;
            color: rgba(0,0,0,0.6);
        }
        
        .auth-footer a {
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 500;
        }
        
        .auth-footer a:hover {
            color: #ff8fab;
        }
        
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-danger {
            background: rgba(245, 87, 108, 0.1);
            color: #f5576c;
            border-left: 4px solid #f5576c;
        }

        .input-group-text {
            background: transparent;
            border: 1px solid rgba(0,0,0,0.06);
            border-right: none;
            color: rgba(0,0,0,0.6);
            border-radius: 10px 0 0 10px;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="<?= base_url('logoeve.png'); ?>" alt="Eventique" style="height:56px; width:auto;">
            <p>Buat akun baru di Eventique</p>
        </div>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-custom">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>
        
        <?php if (validation_errors()): ?>
            <div class="alert alert-danger alert-custom">
                <?= validation_errors(); ?>
            </div>
        <?php endif; ?>
        
        <?= form_open('auth/register'); ?>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" value="<?= set_value('nama'); ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com" value="<?= set_value('email'); ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary-custom w-100">
                <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
            </button>
        <?= form_close(); ?>
        
        <div class="auth-footer d-flex justify-content-center align-items-center">
            <span class="me-2">Sudah punya akun?</span>
            <a href="<?= base_url('auth/login'); ?>" class="btn btn-outline-custom btn-sm">Login</a>
        </div>
    </div>
</div>

</body>
</html>
