<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-person-gear me-2"></i>Profil Vendor
    </h1>
    <p class="page-subtitle">Kelola informasi profil dan layanan vendor Anda</p>
</div>

<div class="row">
    <!-- Profile Form -->
    <div class="col-md-8 mb-4">
        <div class="card-glass p-4">
            <h5 class="mb-4"><i class="bi bi-pencil-square me-2"></i>Update Profil</h5>
            
            <?= form_open('vendor_dashboard/profile'); ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                        <input type="text" name="nama_usaha" class="form-control" value="<?= htmlspecialchars($vendor->nama_usaha); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori Layanan</label>
                        <select name="kategori_layanan" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Dekorasi" <?= $vendor->kategori_layanan == 'Dekorasi' ? 'selected' : ''; ?>>Dekorasi</option>
                            <option value="Catering" <?= $vendor->kategori_layanan == 'Catering' ? 'selected' : ''; ?>>Catering</option>
                            <option value="Dokumentasi" <?= $vendor->kategori_layanan == 'Dokumentasi' ? 'selected' : ''; ?>>Dokumentasi</option>
                            <option value="Entertainment" <?= $vendor->kategori_layanan == 'Entertainment' ? 'selected' : ''; ?>>Entertainment</option>
                            <option value="Sound System" <?= $vendor->kategori_layanan == 'Sound System' ? 'selected' : ''; ?>>Sound System</option>
                            <option value="Fotografi" <?= $vendor->kategori_layanan == 'Fotografi' ? 'selected' : ''; ?>>Fotografi</option>
                            <option value="Videografi" <?= $vendor->kategori_layanan == 'Videografi' ? 'selected' : ''; ?>>Videografi</option>
                            <option value="Wedding Organizer" <?= $vendor->kategori_layanan == 'Wedding Organizer' ? 'selected' : ''; ?>>Wedding Organizer</option>
                            <option value="Lainnya" <?= $vendor->kategori_layanan == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Deskripsi Layanan</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsikan layanan yang Anda tawarkan..."><?= htmlspecialchars($vendor->deskripsi); ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Minimal (Rp)</label>
                        <input type="number" name="harga_minimal" class="form-control" value="<?= $vendor->harga_minimal; ?>" placeholder="0">
                        <small class="text-muted">Harga minimal untuk layanan Anda</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($vendor->alamat); ?>" placeholder="Alamat lengkap">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Kontak <span class="text-danger">*</span></label>
                        <input type="text" name="kontak" class="form-control" value="<?= htmlspecialchars($vendor->kontak); ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($vendor->whatsapp); ?>" placeholder="628xxxxxxxxxx">
                        <small class="text-muted">Format: 628xxxxxxxxxx (tanpa +)</small>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('vendor_dashboard'); ?>" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
    
    <!-- Profile Info -->
    <div class="col-md-4 mb-4">
        <div class="card-glass p-4">
            <h5 class="mb-4"><i class="bi bi-info-circle me-2"></i>Informasi Profil</h5>
            
            <div class="profile-info">
                <div class="info-item mb-3">
                    <label class="info-label">Status Verifikasi</label>
                    <div class="info-value">
                        <?php
                        $status_classes = array(
                            'menunggu' => 'badge-warning-custom',
                            'terverifikasi' => 'badge-success-custom',
                            'ditolak' => 'badge-danger'
                        );
                        $class = isset($status_classes[$vendor->status_verifikasi]) ? $status_classes[$vendor->status_verifikasi] : 'badge-secondary';
                        ?>
                        <span class="badge <?= $class; ?>"><?= ucfirst($vendor->status_verifikasi); ?></span>
                    </div>
                </div>
                
                <div class="info-item mb-3">
                    <label class="info-label">Nama Usaha</label>
                    <div class="info-value"><?= htmlspecialchars($vendor->nama_usaha); ?></div>
                </div>
                
                <div class="info-item mb-3">
                    <label class="info-label">Kategori</label>
                    <div class="info-value">
                        <?php if ($vendor->kategori_layanan): ?>
                            <span class="badge badge-gradient"><?= htmlspecialchars($vendor->kategori_layanan); ?></span>
                        <?php else: ?>
                            <span class="text-muted">Belum diset</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="info-item mb-3">
                    <label class="info-label">Harga Minimal</label>
                    <div class="info-value">Rp <?= number_format($vendor->harga_minimal, 0, ',', '.'); ?></div>
                </div>
                
                <div class="info-item mb-3">
                    <label class="info-label">Kontak</label>
                    <div class="info-value"><?= htmlspecialchars($vendor->kontak ?: 'Belum diset'); ?></div>
                </div>
                
                <div class="info-item mb-3">
                    <label class="info-label">WhatsApp</label>
                    <div class="info-value">
                        <?php if ($vendor->whatsapp): ?>
                            <a href="https://wa.me/<?= $vendor->whatsapp; ?>" target="_blank" class="text-success">
                                <i class="bi bi-whatsapp me-1"></i><?= htmlspecialchars($vendor->whatsapp); ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Belum diset</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php if ($vendor->status_verifikasi == 'menunggu'): ?>
                <div class="alert alert-info mt-3">
                    <i class="bi bi-clock me-2"></i>
                    <small>Profil Anda sedang dalam proses verifikasi admin.</small>
                </div>
            <?php elseif ($vendor->status_verifikasi == 'ditolak'): ?>
                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <small>Verifikasi ditolak. Perbarui profil dan ajukan ulang.</small>
                </div>
            <?php elseif ($vendor->status_verifikasi == 'terverifikasi'): ?>
                <div class="alert alert-success mt-3">
                    <i class="bi bi-check-circle me-2"></i>
                    <small>Profil Anda telah terverifikasi!</small>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Quick Stats -->
        <div class="card-glass p-4 mt-4">
            <h6 class="mb-3"><i class="bi bi-graph-up me-2"></i>Statistik Cepat</h6>
            
            <div class="quick-stats">
                <div class="stat-row mb-2">
                    <span class="stat-label">Request Masuk</span>
                    <span class="stat-value">
                        <a href="<?= base_url('vendor_request/vendor_requests'); ?>" class="text-primary">Lihat</a>
                    </span>
                </div>
                <div class="stat-row mb-2">
                    <span class="stat-label">Review Diterima</span>
                    <span class="stat-value">
                        <a href="<?= base_url('review/vendor_reviews'); ?>" class="text-primary">Lihat</a>
                    </span>
                </div>
                <div class="stat-row mb-2">
                    <span class="stat-label">Gallery Upload</span>
                    <span class="stat-value">
                        <a href="<?= base_url('gallery/upload'); ?>" class="text-success">Upload</a>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-info .info-item {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    padding-bottom: 0.75rem;
}

.profile-info .info-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-secondary);
    display: block;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 0.95rem;
    color: var(--text-primary);
}

.quick-stats .stat-row {
    display: flex;
    justify-content: between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.quick-stats .stat-row:last-child {
    border-bottom: none;
}

.stat-label {
    font-size: 0.875rem;
    color: var(--text-secondary);
    flex-grow: 1;
}

.stat-value {
    font-size: 0.875rem;
    font-weight: 600;
}
</style>