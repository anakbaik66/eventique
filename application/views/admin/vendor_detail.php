<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-shop me-2"></i>Detail Vendor
    </h1>
    <p class="page-subtitle">Informasi lengkap vendor</p>
</div>

<div class="row">
    <!-- Vendor Info -->
    <div class="col-md-8 mb-4">
        <div class="card-glass p-4">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <h5 class="mb-0">
                    <i class="bi bi-building me-2"></i>
                    <?= htmlspecialchars($vendor->nama_usaha); ?>
                </h5>
                <?php
                $status_class = '';
                $status_icon = '';
                switch ($vendor->status_verifikasi) {
                    case 'menunggu':
                        $status_class = 'bg-warning';
                        $status_icon = 'clock-history';
                        break;
                    case 'terverifikasi':
                        $status_class = 'bg-success';
                        $status_icon = 'check-circle';
                        break;
                    case 'ditolak':
                        $status_class = 'bg-danger';
                        $status_icon = 'x-circle';
                        break;
                }
                ?>
                <span class="badge <?= $status_class; ?>">
                    <i class="bi bi-<?= $status_icon; ?> me-1"></i>
                    <?= ucfirst(str_replace('_', ' ', $vendor->status_verifikasi)); ?>
                </span>
            </div>
            
            <div class="vendor-info">
                <div class="info-item mb-3">
                    <strong><i class="bi bi-tag me-2"></i>Kategori:</strong>
                    <span class="badge bg-secondary ms-2"><?= htmlspecialchars($vendor->kategori ?: 'Tidak ada'); ?></span>
                </div>
                
                <?php if (!empty($vendor->no_hp)): ?>
                <div class="info-item mb-3">
                    <strong><i class="bi bi-telephone me-2"></i>No HP:</strong>
                    <?= htmlspecialchars($vendor->no_hp); ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vendor->no_whatsapp)): ?>
                <div class="info-item mb-3">
                    <strong><i class="bi bi-chat-dots me-2"></i>WhatsApp:</strong>
                    <?= htmlspecialchars($vendor->no_whatsapp); ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vendor->alamat)): ?>
                <div class="info-item mb-3">
                    <strong><i class="bi bi-geo-alt me-2"></i>Alamat:</strong>
                    <?= htmlspecialchars($vendor->alamat); ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vendor->deskripsi)): ?>
                <div class="info-item">
                    <strong><i class="bi bi-file-text me-2"></i>Deskripsi:</strong>
                    <div class="mt-2 p-3" style="background: var(--glass-bg); border-radius: 8px;">
                        <?= nl2br(htmlspecialchars($vendor->deskripsi)); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Actions -->
    <div class="col-md-4 mb-4">
        <div class="card-glass p-4">
            <h6 class="mb-3">
                <i class="bi bi-gear me-2"></i>Aksi Admin
            </h6>
            
            <?php if ($vendor->status_verifikasi == 'menunggu'): ?>
                <div class="d-grid gap-2 mb-3">
                    <a href="<?= base_url('admin/approve_vendor/' . $vendor->vendor_id); ?>" 
                       class="btn btn-success" onclick="return confirm('Setujui vendor ini?')">
                        <i class="bi bi-check me-1"></i>Setujui Vendor
                    </a>
                    <a href="<?= base_url('admin/reject_vendor/' . $vendor->vendor_id); ?>" 
                       class="btn btn-danger" onclick="return confirm('Tolak vendor ini?')">
                        <i class="bi bi-x me-1"></i>Tolak Vendor
                    </a>
                </div>
            <?php endif; ?>


            <!-- Reject Modal -->
            <div class="modal fade" id="rejectModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tolak Aplikasi Vendor</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="<?= base_url('admin/reject_vendor/' . $vendor->vendor_id); ?>">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Alasan Penolakan (opsional)</label>
                                    <textarea name="reason" class="form-control" rows="3" 
                                              placeholder="Jelaskan alasan penolakan..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Tolak Vendor</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="d-grid gap-2 mb-3">
                <a href="<?= base_url('admin/delete_vendor/' . $vendor->vendor_id); ?>" 
                   class="btn btn-outline-danger"
                   onclick="return confirm('PERINGATAN: Menghapus vendor akan menghapus semua data terkait termasuk review. Vendor yang memiliki event aktif tidak dapat dihapus. Yakin ingin melanjutkan?')">
                    <i class="bi bi-trash me-1"></i>Hapus Vendor
                </a>
            </div>
            
            <div class="d-grid">
                <a href="<?= base_url('admin/vendors'); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="card-glass p-4 mt-4">
            <h6 class="mb-3">
                <i class="bi bi-graph-up me-2"></i>Statistik
            </h6>
            <div class="stat-item mb-2">
                <strong>Total Event:</strong>
                <span class="float-end"><?= count($vendor_events); ?></span>
            </div>
            <div class="stat-item">
                <strong>Vendor ID:</strong>
                <span class="float-end">#<?= $vendor->vendor_id; ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Events List -->
<?php if (!empty($vendor_events)): ?>
<div class="card-glass p-4">
    <h5 class="mb-4">
        <i class="bi bi-calendar-event me-2"></i>Event yang Ditangani
    </h5>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Event</th>
                    <th>Tanggal</th>
                    <th>Peran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vendor_events as $event): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($event->nama_event); ?></strong>
                        <?php if (!empty($event->lokasi_event)): ?>
                            <br><small class="text-muted">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($event->lokasi_event); ?>
                            </small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <i class="bi bi-calendar3 me-1"></i>
                        <?= date('d/m/Y', strtotime($event->tanggal_event)); ?>
                    </td>
                    <td>
                        <?php if (!empty($event->peran_vendor)): ?>
                            <span class="badge bg-info"><?= htmlspecialchars($event->peran_vendor); ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $event_status_class = '';
                        switch ($event->status) {
                            case 'planning': $event_status_class = 'bg-secondary'; break;
                            case 'in_progress': $event_status_class = 'bg-primary'; break;
                            case 'completed': $event_status_class = 'bg-success'; break;
                            case 'cancelled': $event_status_class = 'bg-danger'; break;
                        }
                        ?>
                        <span class="badge <?= $event_status_class; ?>">
                            <?= ucfirst(str_replace('_', ' ', $event->status)); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<style>
.info-item {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
}

.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.stat-item:last-child {
    border-bottom: none;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: var(--text-primary);
}
</style>