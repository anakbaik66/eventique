<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </h1>
    <p class="page-subtitle lead-contrast">Selamat datang kembali, <?= $user['nama']; ?>!</p>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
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
    
    <div class="col-md-3 mb-3">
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
    
    <div class="col-md-3 mb-3">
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
    
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ee9ca7 0%, #ffdde1 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Total Checklist</h6>
                    <h2 class="mb-0"><?= $stats['total_checklist']; ?></h2>
                </div>
                <i class="bi bi-list-check" style="font-size: 2.5rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Events -->
<div class="card-glass p-4">
    <h5 class="mb-4">
        <i class="bi bi-calendar3 me-2"></i>Event Terbaru
    </h5>
    
    <?php if (empty($events)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada event. <a href="<?= base_url('event'); ?>">Buat event pertama Anda!</a></p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach (array_slice($events, 0, 6) as $event): ?>
                <div class="col-md-6 mb-4">
                    <div class="event-card p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h6 class="mb-0"><?= htmlspecialchars($event->nama_event); ?></h6>
                            <?php if (strtotime($event->tanggal_event) >= strtotime(date('Y-m-d'))): ?>
                                <span class="badge badge-gradient">Mendatang</span>
                            <?php else: ?>
                                <span class="badge badge-success-custom">Selesai</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="event-details mb-3">
                            <div class="detail-item mb-2">
                                <i class="bi bi-calendar3 me-2 text-muted"></i>
                                <small><?= date('d M Y', strtotime($event->tanggal_event)); ?></small>
                            </div>
                            
                            <?php if (!empty($event->lokasi_event)): ?>
                            <div class="detail-item mb-2">
                                <i class="bi bi-geo-alt me-2 text-muted"></i>
                                <small><?= htmlspecialchars($event->lokasi_event); ?></small>
                            </div>
                            <?php endif; ?>
                            
                            <div class="detail-item">
                                <i class="bi bi-currency-dollar me-2 text-muted"></i>
                                <small>Rp <?= number_format($event->total_anggaran, 0, ',', '.'); ?></small>
                            </div>
                        </div>
                        
                        <!-- Progress Bar for Event -->
                        <?php
                        $this->load->model('Checklist_model');
                        $progress = $this->Checklist_model->get_progress($event->event_id);
                        $percentage = $progress['total'] > 0 ? round(($progress['done'] / $progress['total']) * 100) : 0;
                        ?>
                        
                        <div class="event-progress mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted">Progress Checklist</small>
                                <small class="badge bg-primary"><?= $percentage; ?>%</small>
                            </div>
                            <div class="progress" style="height: 8px; background: rgba(0, 0, 0, 0.1); border-radius: 10px;">
                                <div class="progress-bar" 
                                     style="width: <?= $percentage; ?>%; 
                                            background: <?= $percentage == 100 ? 'var(--primary-green-gradient)' : 'var(--primary-gradient)'; ?>; 
                                            border-radius: 10px; 
                                            transition: width 0.6s ease;" 
                                     role="progressbar"></div>
                            </div>
                            <div class="mt-1">
                                <small class="text-muted">
                                    <?= $progress['done']; ?> dari <?= $progress['total']; ?> tugas selesai
                                </small>
                            </div>
                        </div>
                        
                        <div class="event-actions">
                            <div class="btn-group w-100">
                                <a href="<?= base_url('event/edit/' . $event->event_id); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <a href="<?= base_url('checklist?event_id=' . $event->event_id); ?>" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-check2-square me-1"></i>Checklist
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (count($events) > 6): ?>
            <div class="text-center mt-3">
                <a href="<?= base_url('event'); ?>" class="btn btn-primary-custom">
                    Lihat Semua Event <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <a href="<?= base_url('event'); ?>" class="card-glass p-4 d-block text-decoration-none">
            <div class="d-flex align-items-center">
                <div class="me-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-plus-lg" style="font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h6 class="mb-1 text-contrast">Buat Event Baru</h6>
                    <small class="text-muted">Mulai merencanakan event</small>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-4 mb-3">
        <a href="<?= base_url('vendor'); ?>" class="card-glass p-4 d-block text-decoration-none">
            <div class="d-flex align-items-center">
                <div class="me-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-shop" style="font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h6 class="mb-1 text-contrast">Kelola Vendor</h6>
                    <small class="text-muted">Tambah dan atur vendor</small>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-4 mb-3">
        <a href="<?= base_url('checklist'); ?>" class="card-glass p-4 d-block text-decoration-none">
            <div class="d-flex align-items-center">
                <div class="me-3" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-check2-square" style="font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h6 class="mb-1 text-contrast">Lihat Checklist</h6>
                    <small class="text-muted">Pantau progress event</small>
                </div>
            </div>
        </a>
    </div>
</div>
