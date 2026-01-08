<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-speedometer2 me-2"></i>Admin Dashboard
    </h1>
    <p class="page-subtitle">Kelola sistem Eventique</p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-glass p-3 text-center">
            <div class="stat-icon mb-2">
                <i class="bi bi-clock-history" style="font-size: 2rem; color: var(--accent-pink);"></i>
            </div>
            <h3 class="mb-1"><?= $pending_vendors; ?></h3>
            <p class="text-muted mb-0">Vendor Menunggu</p>
            <a href="<?= base_url('admin/vendors?status=pending'); ?>" class="btn btn-sm btn-outline-primary mt-2">
                <i class="bi bi-eye me-1"></i>Lihat
            </a>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card-glass p-3 text-center">
            <div class="stat-icon mb-2">
                <i class="bi bi-shop" style="font-size: 2rem; color: var(--primary-green);"></i>
            </div>
            <h3 class="mb-1"><?= $total_vendors; ?></h3>
            <p class="text-muted mb-0">Vendor Aktif</p>
            <a href="<?= base_url('admin/vendors?status=verified'); ?>" class="btn btn-sm btn-outline-success mt-2">
                <i class="bi bi-eye me-1"></i>Lihat
            </a>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card-glass p-3 text-center">
            <div class="stat-icon mb-2">
                <i class="bi bi-people" style="font-size: 2rem; color: var(--accent-blue);"></i>
            </div>
            <h3 class="mb-1"><?= $total_customers; ?></h3>
            <p class="text-muted mb-0">Customer</p>
            <a href="<?= base_url('admin/customers'); ?>" class="btn btn-sm btn-outline-info mt-2">
                <i class="bi bi-eye me-1"></i>Lihat
            </a>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card-glass p-3 text-center">
            <div class="stat-icon mb-2">
                <i class="bi bi-x-circle" style="font-size: 2rem; color: var(--accent-red);"></i>
            </div>
            <h3 class="mb-1"><?= $rejected_vendors; ?></h3>
            <p class="text-muted mb-0">Vendor Ditolak</p>
            <a href="<?= base_url('admin/vendors?status=rejected'); ?>" class="btn btn-sm btn-outline-danger mt-2">
                <i class="bi bi-eye me-1"></i>Lihat
            </a>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card-glass p-3 text-center">
            <div class="stat-icon mb-2">
                <i class="bi bi-calendar-event" style="font-size: 2rem; color: var(--accent-orange);"></i>
            </div>
            <h3 class="mb-1"><?= $total_events; ?></h3>
            <p class="text-muted mb-0">Total Event</p>
        </div>
    </div>
</div>

<!-- Vendor Management Section -->
<?php if (!empty($inactive_vendors)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card-glass p-4">
            <h5 class="mb-3">
                <i class="bi bi-exclamation-triangle text-warning me-2"></i>Vendor Tidak Aktif
            </h5>
            <p class="text-muted mb-3">Vendor yang sudah terverifikasi tapi belum pernah mendapat event. Pertimbangkan untuk menghapus jika tidak diperlukan.</p>
            
            <div class="row">
                <?php foreach (array_slice($inactive_vendors, 0, 6) as $vendor): ?>
                <div class="col-md-4 mb-2">
                    <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                        <span><?= htmlspecialchars($vendor->nama_usaha); ?></span>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= base_url('admin/vendor_detail/' . $vendor->vendor_id); ?>" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= base_url('admin/delete_vendor/' . $vendor->vendor_id); ?>" 
                               class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Hapus vendor yang tidak aktif ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($inactive_vendors) > 6): ?>
            <div class="text-center mt-3">
                <a href="<?= base_url('admin/vendors?status=verified'); ?>" class="btn btn-outline-primary">
                    Lihat Semua Vendor <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card-glass p-4">
            <h5 class="mb-3">
                <i class="bi bi-lightning me-2"></i>Aksi Cepat
            </h5>
            <div class="d-grid gap-2">
                <a href="<?= base_url('admin/vendors?status=pending'); ?>" class="btn btn-outline-primary">
                    <i class="bi bi-clock-history me-2"></i>Verifikasi Vendor Pending
                    <?php if ($pending_vendors > 0): ?>
                        <span class="badge bg-danger ms-2"><?= $pending_vendors; ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('admin/vendors'); ?>" class="btn btn-outline-success">
                    <i class="bi bi-shop me-2"></i>Kelola Semua Vendor
                </a>
                <a href="<?= base_url('admin/customers'); ?>" class="btn btn-outline-info">
                    <i class="bi bi-people me-2"></i>Kelola Customer
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card-glass p-4">
            <h5 class="mb-3">
                <i class="bi bi-info-circle me-2"></i>Informasi Sistem
            </h5>
            <ul class="list-unstyled">
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    Sistem berjalan normal
                </li>
                <li class="mb-2">
                    <i class="bi bi-database me-2"></i>
                    Database terhubung
                </li>
                <li class="mb-2">
                    <i class="bi bi-shield-check text-success me-2"></i>
                    Keamanan aktif
                </li>
                <?php if (!empty($inactive_vendors)): ?>
                <li class="mb-2">
                    <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                    <?= count($inactive_vendors); ?> vendor tidak aktif
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<style>
:root {
    --primary-green: #11998e;
    --accent-blue: #3b82f6;
    --accent-orange: #f59e0b;
    --accent-red: #ef4444;
}

.stat-icon {
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-glass {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}
</style>