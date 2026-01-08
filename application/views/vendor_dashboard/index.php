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

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <div class="stat-info">
                <h4><?= $request_stats['pending'] ?? 0; ?></h4>
                <p>Request Menunggu</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card secondary">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-info">
                <h4><?= $request_stats['approved'] ?? 0; ?></h4>
                <p>Request Disetujui</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: var(--primary-green-gradient);">
            <div class="stat-icon">
                <i class="bi bi-star-fill"></i>
            </div>
            <div class="stat-info">
                <h4><?= $review_stats['avg_rating'] ?? 0; ?></h4>
                <p>Rating Rata-rata</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="stat-icon">
                <i class="bi bi-chat-quote"></i>
            </div>
            <div class="stat-info">
                <h4><?= $review_stats['total_reviews'] ?? 0; ?></h4>
                <p>Total Review</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-3"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
    <div class="row">
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('vendor_request/vendor_requests'); ?>" class="btn btn-gradient w-100">
                <i class="bi bi-inbox me-1"></i>Lihat Request
                <?php if (($request_stats['pending'] ?? 0) > 0): ?>
                    <span class="badge bg-light text-dark ms-1"><?= $request_stats['pending']; ?></span>
                <?php endif; ?>
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('vendor_dashboard/profile'); ?>" class="btn btn-outline-primary w-100">
                <i class="bi bi-person-gear me-1"></i>Update Profil
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('gallery/upload'); ?>" class="btn btn-outline-success w-100">
                <i class="bi bi-cloud-upload me-1"></i>Upload Inspirasi
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('review/vendor_reviews'); ?>" class="btn btn-outline-info w-100">
                <i class="bi bi-star me-1"></i>Lihat Review
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Requests -->
    <div class="col-md-6 mb-4">
        <div class="card-glass p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5><i class="bi bi-clock-history me-2"></i>Request Terbaru</h5>
                <a href="<?= base_url('vendor_request/vendor_requests'); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            
            <?php if (empty($recent_requests)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted mt-2">Belum ada request masuk</p>
                </div>
            <?php else: ?>
                <div class="request-list">
                    <?php foreach ($recent_requests as $request): ?>
                        <div class="request-item p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><?= htmlspecialchars($request->customer_name); ?></h6>
                                    <p class="mb-1 text-muted"><?= htmlspecialchars($request->layanan_diminta); ?></p>
                                    <small class="text-muted">Rp <?= number_format($request->budget_estimasi, 0, ',', '.'); ?></small>
                                </div>
                                <div class="text-end">
                                    <?php
                                    $status_classes = array(
                                        'menunggu' => 'badge-warning-custom',
                                        'disetujui' => 'badge-success-custom',
                                        'ditolak' => 'badge-danger',
                                        'selesai' => 'badge-gradient'
                                    );
                                    $class = isset($status_classes[$request->status_request]) ? $status_classes[$request->status_request] : 'badge-secondary';
                                    ?>
                                    <span class="badge <?= $class; ?> mb-1"><?= ucfirst($request->status_request); ?></span>
                                    <br><small class="text-muted"><?= date('d M', strtotime($request->tanggal_request)); ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Reviews -->
    <div class="col-md-6 mb-4">
        <div class="card-glass p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5><i class="bi bi-star-fill me-2"></i>Review Terbaru</h5>
                <a href="<?= base_url('review/vendor_reviews'); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            
            <?php if (empty($recent_reviews)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-star" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted mt-2">Belum ada review</p>
                </div>
            <?php else: ?>
                <div class="review-list">
                    <?php foreach ($recent_reviews as $review): ?>
                        <div class="review-item p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0"><?= htmlspecialchars($review->customer_name); ?></h6>
                                <div class="rating-display">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $review->rating ? '-fill' : ''; ?>" style="color: #ffc107; font-size: 0.8rem;"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="mb-1 text-muted small"><?= htmlspecialchars(substr($review->komentar, 0, 80)); ?><?= strlen($review->komentar) > 80 ? '...' : ''; ?></p>
                            <small class="text-muted"><?= date('d M Y', strtotime($review->tanggal_review)); ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Assigned Events -->
<?php if (!empty($assigned_events)): ?>
<div class="card-glass p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5><i class="bi bi-calendar-check me-2"></i>Event yang Ditugaskan</h5>
        <a href="<?= base_url('vendor/orders'); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Tanggal</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Anggaran</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assigned_events as $event): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($event->nama_event); ?></strong>
                            <?php if (!empty($event->lokasi_event)): ?>
                                <br><small class="text-muted"><?= htmlspecialchars($event->lokasi_event); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y', strtotime($event->tanggal_event)); ?></td>
                        <td>
                            <?php if (!empty($event->peran_vendor)): ?>
                                <span class="badge badge-gradient"><?= htmlspecialchars($event->peran_vendor); ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $status_classes = array(
                                'draft' => 'badge-warning-custom',
                                'aktif' => 'badge-gradient',
                                'selesai' => 'badge-success-custom'
                            );
                            $class = isset($status_classes[$event->status_event]) ? $status_classes[$event->status_event] : 'badge-gradient';
                            ?>
                            <span class="badge <?= $class; ?>"><?= ucfirst($event->status_event); ?></span>
                        </td>
                        <td>Rp <?= number_format($event->total_anggaran, 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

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