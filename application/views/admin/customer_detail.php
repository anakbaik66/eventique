<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-person me-2"></i>Detail Customer
    </h1>
    <p class="page-subtitle">Informasi lengkap customer</p>
</div>

<div class="row">
    <!-- Customer Info -->
    <div class="col-md-8 mb-4">
        <div class="card-glass p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="avatar-circle-large me-3">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <h5 class="mb-1"><?= htmlspecialchars($customer->nama); ?></h5>
                    <span class="badge bg-primary">Customer</span>
                </div>
            </div>
            
            <div class="customer-info">
                <div class="info-item mb-3">
                    <strong><i class="bi bi-envelope me-2"></i>Email:</strong>
                    <?= htmlspecialchars($customer->email); ?>
                </div>
                
                <div class="info-item mb-3">
                    <strong><i class="bi bi-calendar-plus me-2"></i>Tanggal Daftar:</strong>
                    <?= date('d F Y', strtotime($customer->tanggal_daftar)); ?>
                </div>
                
                <div class="info-item">
                    <strong><i class="bi bi-hash me-2"></i>User ID:</strong>
                    #<?= $customer->user_id; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="col-md-4 mb-4">
        <div class="card-glass p-4">
            <h6 class="mb-3">
                <i class="bi bi-graph-up me-2"></i>Statistik
            </h6>
            
            <div class="stat-item mb-3">
                <div class="stat-icon">
                    <i class="bi bi-calendar-event" style="font-size: 2rem; color: var(--accent-pink);"></i>
                </div>
                <div class="stat-content">
                    <h4 class="mb-0"><?= count($customer_events); ?></h4>
                    <small class="text-muted">Total Event</small>
                </div>
            </div>
            
            <?php
            $active_events = array_filter($customer_events, function($event) {
                return $event->status_event == 'aktif';
            });
            $completed_events = array_filter($customer_events, function($event) {
                return $event->status_event == 'selesai';
            });
            ?>
            
            <div class="stat-detail mb-2">
                <span class="text-muted">Aktif:</span>
                <span class="float-end"><strong><?= count($active_events); ?></strong></span>
            </div>
            <div class="stat-detail">
                <span class="text-muted">Selesai:</span>
                <span class="float-end"><strong><?= count($completed_events); ?></strong></span>
            </div>
        </div>
        
        <div class="card-glass p-4 mt-4">
            <div class="d-grid">
                <a href="<?= base_url('admin/customers'); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Events List -->
<?php if (!empty($customer_events)): ?>
<div class="card-glass p-4">
    <h5 class="mb-4">
        <i class="bi bi-calendar-event me-2"></i>Event Customer
    </h5>
    
    <div class="row">
        <?php foreach ($customer_events as $event): ?>
        <div class="col-md-6 mb-3">
            <div class="event-card p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-0"><?= htmlspecialchars($event->nama_event); ?></h6>
                    <?php
                    $event_status_class = '';
                    switch ($event->status_event) {
                        case 'draft': $event_status_class = 'bg-secondary'; break;
                        case 'aktif': $event_status_class = 'bg-primary'; break;
                        case 'selesai': $event_status_class = 'bg-success'; break;
                    }
                    ?>
                    <span class="badge <?= $event_status_class; ?>"><?= ucfirst($event->status_event); ?></span>
                </div>
                
                <div class="event-details">
                    <div class="detail-item mb-1">
                        <i class="bi bi-calendar3 me-2 text-muted"></i>
                        <small><?= date('d/m/Y', strtotime($event->tanggal_event)); ?></small>
                    </div>
                    
                    <?php if (!empty($event->lokasi_event)): ?>
                    <div class="detail-item mb-1">
                        <i class="bi bi-geo-alt me-2 text-muted"></i>
                        <small><?= htmlspecialchars($event->lokasi_event); ?></small>
                    </div>
                    <?php endif; ?>
                    
                    <div class="detail-item">
                        <i class="bi bi-currency-dollar me-2 text-muted"></i>
                        <small>Rp <?= number_format($event->total_anggaran, 0, ',', '.'); ?></small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php else: ?>
<div class="card-glass p-5 text-center">
    <i class="bi bi-calendar-x" style="font-size: 3rem; color: var(--text-secondary);"></i>
    <h5 class="mt-3 text-muted">Belum Ada Event</h5>
    <p class="text-muted">Customer ini belum membuat event apapun.</p>
</div>
<?php endif; ?>

<style>
.avatar-circle-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--secondary-gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-primary);
    font-size: 2.5rem;
}

.info-item {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--glass-bg);
    border-radius: 8px;
}

.stat-content h4 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--accent-pink);
}

.stat-detail {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.stat-detail:last-child {
    border-bottom: none;
}

.event-card {
    background: var(--glass-bg);
    border-radius: 12px;
    border: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.event-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.detail-item {
    display: flex;
    align-items: center;
}
</style>