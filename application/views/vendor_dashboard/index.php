<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard Vendor
    </h1>
    <p class="page-subtitle">Selamat datang, <?= htmlspecialchars($vendor->nama_usaha); ?>!</p>
</div>

<!-- Vendor Status Alert -->
<?php if ($vendor->status_verifikasi != 'terverifikasi'): ?>
<div class="alert alert-warning mb-4">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Status Verifikasi:</strong> 
    <?php if ($vendor->status_verifikasi == 'menunggu'): ?>
        Akun Anda sedang dalam proses verifikasi admin. Anda akan mendapat notifikasi setelah diverifikasi.
    <?php elseif ($vendor->status_verifikasi == 'ditolak'): ?>
        Verifikasi akun ditolak. Silakan perbarui profil dan ajukan ulang.
        <a href="<?= base_url('vendor_dashboard/profile'); ?>" class="btn btn-sm btn-outline-warning ms-2">Update Profil</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Statistics Cards - removed request/review stats in non-payment revision -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="stat-info">
                <h4><?= htmlspecialchars($vendor->nama_usaha); ?></h4>
                <p>Nama Usaha</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card secondary">
            <div class="stat-icon">
                <i class="bi bi-briefcase"></i>
            </div>
            <div class="stat-info">
                <h4><?= htmlspecialchars($vendor->kategori ?? 'N/A'); ?></h4>
                <p>Kategori Layanan</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-info">
                <h4><?= ucfirst($vendor->status_verifikasi); ?></h4>
                <p>Status Verifikasi</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-3"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
    <div class="row">
        <div class="col-md-4 mb-2">
            <a href="<?= base_url('vendor_dashboard/profile'); ?>" class="btn btn-gradient w-100">
                <i class="bi bi-person-gear me-1"></i>Update Profil
            </a>
        </div>
        <div class="col-md-4 mb-2">
            <a href="<?= base_url('gallery/upload'); ?>" class="btn btn-outline-success w-100">
                <i class="bi bi-cloud-upload me-1"></i>Upload Portfolio
            </a>
        </div>
        <div class="col-md-4 mb-2">
            <a href="<?= base_url('vendor_dashboard/profile'); ?>" class="btn btn-outline-info w-100">
                <i class="bi bi-info-circle me-1"></i>Lihat Profil Saya
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Requests section removed - Non-payment revision -->
    <!-- Recent Reviews section removed - Non-payment revision -->
</div>

<!-- Assigned Events section removed - Non-payment revision (vendor no longer manages events) -->

<style>
.stat-card {
    background: var(--primary-gradient);
    border-radius: 16px;
    padding: 1.5rem;
    color: white;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-card.secondary {
    background: var(--secondary-gradient);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-info h4 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stat-info p {
    font-size: 0.875rem;
    opacity: 0.9;
    margin-bottom: 0;
}

.request-item, .review-item {
    background: rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.request-item:hover, .review-item:hover {
    background: rgba(0, 0, 0, 0.05);
    transform: translateX(5px);
}

.request-list, .review-list {
    max-height: 400px;
    overflow-y: auto;
}

.request-list::-webkit-scrollbar, .review-list::-webkit-scrollbar {
    width: 4px;
}

.request-list::-webkit-scrollbar-track, .review-list::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 2px;
}

.request-list::-webkit-scrollbar-thumb, .review-list::-webkit-scrollbar-thumb {
    background: var(--accent-pink);
    border-radius: 2px;
}
</style>