<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard Customer
    </h1>
    <p class="page-subtitle lead-contrast">Selamat datang kembali, <?= $user['nama']; ?>!</p>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 text-contrast">Total Event</h6>
                    <h2 class="mb-0"><?= $stats['total_events']; ?></h2>
                </div>
                <i class="bi bi-calendar-event" style="font-size: 2.5rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="stat-card secondary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Event Mendatang</h6>
                    <h2 class="mb-0"><?= $stats['upcoming_events']; ?></h2>
                </div>
                <i class="bi bi-calendar-check" style="font-size: 2.5rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Checklist Selesai</h6>
                    <h2 class="mb-0"><?= $stats['total_checklist_done']; ?></h2>
                </div>
                <i class="bi bi-check2-all" style="font-size: 2.5rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-3"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
    <div class="row">
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('event'); ?>" class="btn btn-gradient w-100">
                <i class="bi bi-plus-circle me-1"></i>Buat Event Baru
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('budget'); ?>" class="btn btn-outline-primary w-100">
                <i class="bi bi-wallet2 me-1"></i>Kelola Budget
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('gallery'); ?>" class="btn btn-outline-success w-100">
                <i class="bi bi-images me-1"></i>Cari Inspirasi
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="<?= base_url('vendor/apply'); ?>" class="btn btn-outline-warning w-100">
                <i class="bi bi-shop me-1"></i>Daftar Jadi Vendor
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Events -->
    <div class="col-md-8 mb-4">
        <div class="card-glass p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5><i class="bi bi-calendar3 me-2"></i>Event Terbaru</h5>
                <a href="<?= base_url('event'); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            
            <?php if (empty($events)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x" style="font-size: 4rem; opacity: 0.3;"></i>
                    <p class="mt-3 text-muted">Belum ada event. <a href="<?= base_url('event'); ?>">Buat event pertama Anda!</a></p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach (array_slice($events, 0, 4) as $event): ?>
                        <div class="col-md-6 mb-3">
                            <div class="event-card p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0"><?= htmlspecialchars($event->nama_event); ?></h6>
                                    <?php if (strtotime($event->tanggal_event) >= strtotime(date('Y-m-d'))): ?>
                                        <span class="badge badge-gradient">Mendatang</span>
                                    <?php else: ?>
                                        <span class="badge badge-success-custom">Selesai</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="event-details mb-2">
                                    <div class="detail-item mb-1">
                                        <i class="bi bi-calendar3 me-2 text-muted"></i>
                                        <small><?= date('d M Y', strtotime($event->tanggal_event)); ?></small>
                                    </div>
                                    <div class="detail-item">
                                        <i class="bi bi-currency-dollar me-2 text-muted"></i>
                                        <small>Rp <?= number_format($event->total_anggaran, 0, ',', '.'); ?></small>
                                    </div>
                                </div>
                                
                                <!-- Progress Bar for Event -->
                                <?php
                                $progress = $this->Checklist_model->get_progress($event->event_id);
                                $percentage = $progress['total'] > 0 ? round(($progress['done'] / $progress['total']) * 100) : 0;
                                ?>
                                
                                <div class="event-progress mb-2">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-muted">Progress</small>
                                        <small class="badge bg-primary"><?= $percentage; ?>%</small>
                                    </div>
                                    <div class="progress" style="height: 6px; background: rgba(0, 0, 0, 0.1); border-radius: 10px;">
                                        <div class="progress-bar" 
                                             style="width: <?= $percentage; ?>%; 
                                                    background: <?= $percentage == 100 ? 'var(--primary-green-gradient)' : 'var(--primary-gradient)'; ?>; 
                                                    border-radius: 10px; 
                                                    transition: width 0.6s ease;" 
                                             role="progressbar"></div>
                                    </div>
                                </div>
                                
                                <div class="event-actions">
                                    <div class="btn-group w-100">
                                        <a href="<?= base_url('event/edit/' . $event->event_id); ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('checklist?event_id=' . $event->event_id); ?>" class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-check2-square"></i>
                                        </a>
                                        <a href="<?= base_url('budget/detail/' . $event->event_id); ?>" class="btn btn-outline-info btn-sm">
                                            <i class="bi bi-wallet2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Planning Tips & Gallery Focus -->
    <div class="col-md-4 mb-4">
        <div class="card-glass p-4">
            <h5 class="mb-3"><i class="bi bi-lightbulb me-2"></i>Tips Perencanaan</h5>
            <div class="activity-item p-3 mb-3">
                <small class="fw-bold d-block mb-1">Mulai Perencanaan</small>
                <small class="text-muted">Gunakan modul Checklist untuk memastikan tidak ada tugas yang terlewatkan selama persiapan event Anda.</small>
            </div>
            <div class="activity-item p-3 mb-3">
                <small class="fw-bold d-block mb-1">Cari Inspirasi</small>
                <small class="text-muted">Lihat galeri dekorasi kami untuk menemukan tema yang paling sesuai dengan impian Anda.</small>
            </div>
            <div class="activity-item p-3">
                <small class="fw-bold d-block mb-1">Catatan Anggaran</small>
                <small class="text-muted">Pantau selisih biaya estimasi dan realisasi agar keuangan Anda tetap terkendali.</small>
            </div>
            <hr>
            <a href="<?= base_url('gallery'); ?>" class="btn btn-outline-success btn-sm w-100">
                <i class="bi bi-images me-1"></i>Lihat Galeri Inspirasi
            </a>
        </div>
    </div>
</div>

<style>
.stat-card {
    background: var(--primary-gradient);
    border-radius: 16px;
    padding: 1.5rem;
    color: white;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-card.secondary {
    background: var(--secondary-gradient);
}

.event-card {
    background: rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.05);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.event-card:hover {
    background: rgba(0, 0, 0, 0.05);
    transform: translateY(-2px);
}

.activity-item {
    background: rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.activity-item:hover {
    background: rgba(0, 0, 0, 0.05);
}
</style>