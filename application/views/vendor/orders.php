<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-bag-check me-2"></i>Pesanan Saya
    </h1>
    <p class="page-subtitle">Event yang menggunakan jasa vendor Anda</p>
</div>

<?php if (empty($orders)): ?>
<div class="card-glass p-5 text-center">
    <i class="bi bi-bag" style="font-size: 3rem; color: var(--text-secondary);"></i>
    <h5 class="mt-3 text-muted">Belum Ada Pesanan</h5>
    <p class="text-muted">Anda belum mendapat pesanan dari customer. Pastikan profil vendor Anda sudah lengkap dan menarik.</p>
    <a href="<?= base_url('vendor/profile'); ?>" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i>Lengkapi Profil
    </a>
</div>
<?php else: ?>
<div class="row">
    <?php foreach ($orders as $order): ?>
    <div class="col-md-6 mb-4">
        <div class="card-glass p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-event me-2"></i>
                    <?= htmlspecialchars($order->nama_event); ?>
                </h5>
                <span class="badge bg-primary"><?= ucfirst($order->status_event); ?></span>
            </div>
            
            <div class="order-details mb-3">
                <div class="detail-item mb-2">
                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                    <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($order->tanggal_event)); ?>
                </div>
                
                <?php if (!empty($order->lokasi_event)): ?>
                <div class="detail-item mb-2">
                    <i class="bi bi-geo-alt me-2 text-muted"></i>
                    <strong>Lokasi:</strong> <?= htmlspecialchars($order->lokasi_event); ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($order->peran_vendor)): ?>
                <div class="detail-item mb-2">
                    <i class="bi bi-briefcase me-2 text-muted"></i>
                    <strong>Peran:</strong> <?= htmlspecialchars($order->peran_vendor); ?>
                </div>
                <?php endif; ?>
                
                <div class="detail-item mb-2">
                    <i class="bi bi-currency-dollar me-2 text-muted"></i>
                    <strong>Budget Event:</strong> Rp <?= number_format($order->total_anggaran, 0, ',', '.'); ?>
                </div>
            </div>
            
            <?php if (!empty($order->deskripsi_event)): ?>
            <div class="order-description mb-3">
                <strong>Deskripsi:</strong>
                <p class="text-muted mb-0 mt-1"><?= nl2br(htmlspecialchars($order->deskripsi_event)); ?></p>
            </div>
            <?php endif; ?>
            
            <div class="order-actions">
                <div class="btn-group w-100">
                    <a href="<?= base_url('checklist?event_id=' . $order->event_id); ?>" 
                       class="btn btn-outline-primary">
                        <i class="bi bi-check2-square me-1"></i>Checklist
                    </a>
                    <a href="<?= base_url('vendor/upload_deliverable/' . $order->event_id); ?>" 
                       class="btn btn-outline-success">
                        <i class="bi bi-upload me-1"></i>Upload
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Summary Card -->
<div class="card-glass p-4 mt-4">
    <h5 class="mb-3">
        <i class="bi bi-graph-up me-2"></i>Ringkasan
    </h5>
    <div class="row text-center">
        <div class="col-md-4">
            <div class="summary-item">
                <h3 class="text-primary"><?= count($orders); ?></h3>
                <p class="text-muted mb-0">Total Pesanan</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-item">
                <?php
                $active_orders = array_filter($orders, function($order) {
                    return $order->status_event == 'aktif';
                });
                ?>
                <h3 class="text-success"><?= count($active_orders); ?></h3>
                <p class="text-muted mb-0">Sedang Berlangsung</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-item">
                <?php
                $completed_orders = array_filter($orders, function($order) {
                    return $order->status_event == 'selesai';
                });
                ?>
                <h3 class="text-info"><?= count($completed_orders); ?></h3>
                <p class="text-muted mb-0">Selesai</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.detail-item {
    display: flex;
    align-items: flex-start;
    font-size: 0.9rem;
}

.order-description {
    background: var(--glass-bg);
    padding: 1rem;
    border-radius: 8px;
    border-left: 3px solid var(--accent-pink);
}

.summary-item {
    padding: 1rem;
}

.summary-item h3 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.btn-group .btn {
    flex: 1;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
}
</style>