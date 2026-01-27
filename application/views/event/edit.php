<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-pencil-square me-2"></i>Edit Event
    </h1>
    <p class="page-subtitle">Perbarui informasi event Anda</p>
</div>

<!-- Form Edit Event -->
<div class="card-glass p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>Informasi Event
        </h5>
        <a href="<?= base_url('event'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
    
    <?= form_open('event/update/' . $event->event_id); ?>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Jenis Event <span class="text-danger">*</span></label>
                <select name="nama_event" class="form-select" required>
                    <option value="">-- Pilih Jenis Event --</option>
                    <option value="Ulang Tahun" <?= $event->nama_event == 'Ulang Tahun' ? 'selected' : ''; ?>>Ulang Tahun</option>
                    <option value="Lamaran" <?= $event->nama_event == 'Lamaran' ? 'selected' : ''; ?>>Lamaran</option>
                    <option value="Bridal Shower" <?= $event->nama_event == 'Bridal Shower' ? 'selected' : ''; ?>>Bridal Shower</option>
                    <option value="Gathering (Kecil)" <?= $event->nama_event == 'Gathering (Kecil)' ? 'selected' : ''; ?>>Gathering (Kecil)</option>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Event <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_event" class="form-control" 
                       value="<?= $event->tanggal_event; ?>" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Lokasi Event</label>
                <input type="text" name="lokasi_event" class="form-control" 
                       value="<?= htmlspecialchars($event->lokasi_event); ?>" 
                       placeholder="Lokasi event">
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Total Anggaran (Rp)</label>
                <input type="number" name="total_anggaran" class="form-control" 
                       value="<?= $event->total_anggaran; ?>" 
                       placeholder="0" min="0">
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Pilih Tema</label>
                <select name="tema_id" class="form-select">
                    <option value="">-- Pilih Tema --</option>
                    <?php foreach ($temas as $tema): ?>
                        <option value="<?= $tema->tema_id; ?>" 
                                <?= $event->tema_id == $tema->tema_id ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($tema->nama_tema); ?> (<?= $tema->kategori; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Tema Custom</label>
                <input type="text" name="tema_terpilih" class="form-control" 
                       value="<?= htmlspecialchars($event->tema_terpilih); ?>" 
                       placeholder="Atau tulis tema sendiri">
            </div>
        </div>
        
        <div class="mb-4">
            <label class="form-label">Deskripsi Event</label>
            <textarea name="deskripsi_event" class="form-control" rows="4" 
                      placeholder="Deskripsikan event Anda..."><?= htmlspecialchars($event->deskripsi_event); ?></textarea>
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
            </button>
            <a href="<?= base_url('event'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-1"></i>Batal
            </a>
        </div>
    <?= form_close(); ?>
</div>

<!-- Status Event -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-3">
        <i class="bi bi-gear me-2"></i>Pengaturan Event
    </h5>
    
    <div class="row">
        <div class="col-md-6">
            <div class="status-section">
                <label class="form-label">Status Event</label>
                <div class="current-status mb-3">
                    <?php
                    $status_info = array(
                        'draft' => array('class' => 'badge-warning-custom', 'icon' => 'file-earmark', 'text' => 'Draft'),
                        'aktif' => array('class' => 'badge-gradient', 'icon' => 'play-circle', 'text' => 'Aktif'),
                        'selesai' => array('class' => 'badge-success-custom', 'icon' => 'check-circle', 'text' => 'Selesai')
                    );
                    $current = $status_info[$event->status_event];
                    ?>
                    <span class="badge <?= $current['class']; ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                        <i class="bi bi-<?= $current['icon']; ?> me-1"></i>
                        <?= $current['text']; ?>
                    </span>
                </div>
                
                <?= form_open('event/update_status/' . $event->event_id); ?>
                    <div class="d-flex gap-2">
                        <select name="status_event" class="form-select">
                            <option value="draft" <?= $event->status_event == 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="aktif" <?= $event->status_event == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="selesai" <?= $event->status_event == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-repeat me-1"></i>Update Status
                        </button>
                    </div>
                <?= form_close(); ?>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="event-stats">
                <h6 class="mb-3">Statistik Event</h6>
                
                <?php
                $this->load->model('Checklist_model');
                $this->load->model('Event_vendor_model');
                $progress = $this->Checklist_model->get_progress($event->event_id);
                $vendors = $this->Event_vendor_model->get_by_event($event->event_id);
                ?>
                
                <div class="stat-item mb-2">
                    <i class="bi bi-check2-square me-2 text-muted"></i>
                    <span>Checklist: <?= $progress['done']; ?>/<?= $progress['total']; ?> selesai</span>
                </div>
                
                <div class="stat-item mb-2">
                    <i class="bi bi-shop me-2 text-muted"></i>
                    <span>Vendor: <?= count($vendors); ?> terdaftar</span>
                </div>
                
                <div class="stat-item">
                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                    <span>Dibuat: <?= date('d M Y', strtotime($event->tanggal_event)); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progress Checklist -->
<?php if ($progress['total'] > 0): ?>
<div class="card-glass p-4 mb-4">
    <h5 class="mb-3">
        <i class="bi bi-graph-up me-2"></i>Progress Checklist
    </h5>
    
    <?php $percentage = round(($progress['done'] / $progress['total']) * 100); ?>
    
    <div class="progress-container">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-muted">Kemajuan Persiapan</span>
            <span class="badge bg-primary"><?= $percentage; ?>%</span>
        </div>
        <div class="progress" style="height: 12px; background: rgba(0, 0, 0, 0.1); border-radius: 10px;">
            <div class="progress-bar progress-bar-animated" 
                 style="width: <?= $percentage; ?>%; 
                        background: <?= $percentage == 100 ? 'var(--primary-green-gradient)' : 'var(--primary-gradient)'; ?>; 
                        border-radius: 10px; 
                        transition: width 0.6s ease;" 
                 role="progressbar"></div>
        </div>
        <div class="mt-2">
            <small class="text-muted">
                <?= $progress['done']; ?> dari <?= $progress['total']; ?> tugas selesai
            </small>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="<?= base_url('checklist?event_id=' . $event->event_id); ?>" class="btn btn-outline-success">
            <i class="bi bi-check2-square me-1"></i>Kelola Checklist
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="card-glass p-4">
    <h5 class="mb-3">
        <i class="bi bi-lightning me-2"></i>Aksi Cepat
    </h5>
    
    <div class="row">
        <div class="col-md-4 mb-3">
            <a href="<?= base_url('checklist?event_id=' . $event->event_id); ?>" 
               class="btn btn-outline-success w-100">
                <i class="bi bi-check2-square me-2"></i>
                <div>
                    <strong>Checklist</strong>
                    <br><small>Kelola tugas event</small>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 mb-3">
            <a href="<?= base_url('vendor?event_id=' . $event->event_id); ?>" 
               class="btn btn-outline-primary w-100">
                <i class="bi bi-shop me-2"></i>
                <div>
                    <strong>Vendor</strong>
                    <br><small>Kelola vendor event</small>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 mb-3">
            <a href="<?= base_url('event/delete/' . $event->event_id); ?>" 
               class="btn btn-outline-danger w-100"
               onclick="return confirm('Yakin ingin menghapus event ini? Semua data terkait akan ikut terhapus.')">
                <i class="bi bi-trash me-2"></i>
                <div>
                    <strong>Hapus Event</strong>
                    <br><small>Hapus permanen</small>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
.status-section .current-status {
    padding: 1rem;
    background: var(--glass-bg);
    border-radius: 8px;
    text-align: center;
}

.stat-item {
    display: flex;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.stat-item:last-child {
    border-bottom: none;
}

.progress-container {
    padding: 1rem;
    background: var(--glass-bg);
    border-radius: 8px;
}

.btn.w-100 {
    text-align: left;
    padding: 1rem;
    height: auto;
}

.btn.w-100 div {
    display: inline-block;
    vertical-align: middle;
}
</style>