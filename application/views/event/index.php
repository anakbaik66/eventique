<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-calendar-plus me-2"></i>Manajemen Event & Anggaran
    </h1>
    <p class="page-subtitle">Pembuatan event dan pengelolaan anggaran</p>
</div>

<!-- Form Event -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-plus-circle me-2"></i>Form Event Baru</h5>
    <?php $role = isset($user['peran']) ? $user['peran'] : ''; ?>
    <?php if ($role == 'user' || $role == 'admin'): ?>
    <?= form_open('event/create'); ?>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Jenis Event <span class="text-danger">*</span></label>
                <select name="nama_event" class="form-select" required>
                    <option value="">-- Pilih Jenis Event --</option>
                    <option value="Ulang Tahun">Ulang Tahun</option>
                    <option value="Lamaran">Lamaran</option>
                    <option value="Bridal Shower">Bridal Shower</option>
                    <option value="Gathering (Kecil)">Gathering (Kecil)</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tanggal Event <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_event" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Total Anggaran (Rp)</label>
                <input type="number" name="total_anggaran" class="form-control" placeholder="0">
            </div>
            <div class="col-md-2 mb-3 d-flex align-items-end">
                <button type="submit" class="btn btn-gradient w-100">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Pilih Tema</label>
                <select name="tema_id" class="form-select">
                    <option value="">-- Pilih Tema --</option>
                    <?php foreach ($temas as $tema): ?>
                        <option value="<?= $tema->tema_id; ?>"><?= htmlspecialchars($tema->nama_tema); ?> (<?= $tema->kategori; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tema Custom</label>
                <input type="text" name="tema_terpilih" class="form-control" placeholder="Atau tulis tema sendiri">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi_event" class="form-control" placeholder="Lokasi event">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="deskripsi_event" class="form-control" placeholder="Deskripsi singkat">
            </div>
        </div>
    <?= form_close(); ?>
    <?php else: ?>
        <div class="text-muted">Anda tidak memiliki izin untuk membuat event.</div>
    <?php endif; ?>
</div>

<!-- Daftar Event -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-ul me-2"></i>Daftar Event Anda</h5>
    
    <?php if (empty($events)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada event. Buat event pertama Anda!</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($events as $event): ?>
                <div class="col-md-6 mb-4">
                    <div class="event-card p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="mb-1"><?= htmlspecialchars($event->nama_event); ?></h6>
                                <?php if ($event->tema_terpilih): ?>
                                    <small class="text-muted"><?= htmlspecialchars($event->tema_terpilih); ?></small>
                                <?php endif; ?>
                            </div>
                            <?php 
                            $status_class = array(
                                'draft' => 'badge-warning-custom',
                                'aktif' => 'badge-gradient',
                                'selesai' => 'badge-success-custom'
                            );
                            $class = isset($status_class[$event->status_event]) ? $status_class[$event->status_event] : 'badge-gradient';
                            ?>
                            <span class="badge <?= $class; ?>"><?= ucfirst($event->status_event); ?></span>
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
                            <?php if ($role == 'user' || $role == 'admin'): ?>
                            <div class="btn-group w-100">
                                <button class="btn btn-outline-primary btn-sm" onclick="editEvent(<?= $event->event_id; ?>)" title="Edit">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </button>
                                <a href="<?= base_url('checklist?event_id=' . $event->event_id); ?>" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-check2-square me-1"></i>Checklist
                                </a>
                                <a href="<?= base_url('event/delete/' . $event->event_id); ?>" 
                                   class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('Hapus event ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                            <?php else: ?>
                                <div class="text-center">
                                    <span class="text-muted">Tidak ada aksi tersedia</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function editEvent(eventId) {
    // Redirect to edit page
    window.location.href = BASE_URL + 'event/edit/' + eventId;
}
</script>
