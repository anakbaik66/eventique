<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-shop me-2"></i>Profil Vendor
    </h1>
    <p class="page-subtitle">Kelola informasi bisnis Anda</p>
</div>

<?php if ($vendor): ?>
<div class="card-glass p-4">
    <h5 class="mb-4">
        <i class="bi bi-pencil me-2"></i>Edit Profil Vendor
    </h5>
    
    <?= form_open('vendor/profile'); ?>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nama_usaha" class="form-label">Nama Usaha *</label>
                <input type="text" class="form-control" id="nama_usaha" name="nama_usaha" 
                       value="<?= htmlspecialchars($vendor->nama_usaha); ?>" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="kategori_layanan" class="form-label">Kategori Layanan</label>
                <select class="form-select" id="kategori_layanan" name="kategori_layanan">
                    <option value="">Pilih Kategori</option>
                    <option value="Fotografi" <?= $vendor->kategori_layanan == 'Fotografi' ? 'selected' : ''; ?>>Fotografi</option>
                    <option value="Videografi" <?= $vendor->kategori_layanan == 'Videografi' ? 'selected' : ''; ?>>Videografi</option>
                    <option value="Dekorasi" <?= $vendor->kategori_layanan == 'Dekorasi' ? 'selected' : ''; ?>>Dekorasi</option>
                    <option value="Catering" <?= $vendor->kategori_layanan == 'Catering' ? 'selected' : ''; ?>>Catering</option>
                    <option value="Entertainment" <?= $vendor->kategori_layanan == 'Entertainment' ? 'selected' : ''; ?>>Entertainment</option>
                    <option value="Wedding Organizer" <?= $vendor->kategori_layanan == 'Wedding Organizer' ? 'selected' : ''; ?>>Wedding Organizer</option>
                    <option value="Sound System" <?= $vendor->kategori_layanan == 'Sound System' ? 'selected' : ''; ?>>Sound System</option>
                    <option value="Lainnya" <?= $vendor->kategori_layanan == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="kontak" class="form-label">Kontak</label>
                <input type="text" class="form-control" id="kontak" name="kontak" 
                       value="<?= htmlspecialchars($vendor->kontak); ?>" placeholder="08xxxxxxxxxx">
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="harga_minimal" class="form-label">Harga Minimal</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="harga_minimal" name="harga_minimal" 
                           value="<?= $vendor->harga_minimal; ?>" min="0">
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="2" 
                      placeholder="Alamat lengkap usaha"><?= htmlspecialchars($vendor->alamat); ?></textarea>
        </div>
        
        <div class="mb-4">
            <label for="deskripsi" class="form-label">Deskripsi Usaha</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" 
                      placeholder="Ceritakan tentang usaha Anda..."><?= htmlspecialchars($vendor->deskripsi); ?></textarea>
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check me-1"></i>Simpan Perubahan
            </button>
            <a href="<?= base_url('vendor/my_events'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    <?= form_close(); ?>
</div>

<!-- Status Verifikasi -->
<div class="card-glass p-4 mt-4">
    <h5 class="mb-3">
        <i class="bi bi-shield-check me-2"></i>Status Verifikasi
    </h5>
    
    <div class="d-flex align-items-center">
        <?php
        $status_class = '';
        $status_icon = '';
        $status_text = '';
        switch ($vendor->status_verifikasi) {
            case 'menunggu':
                $status_class = 'text-warning';
                $status_icon = 'clock-history';
                $status_text = 'Menunggu Verifikasi Admin';
                break;
            case 'terverifikasi':
                $status_class = 'text-success';
                $status_icon = 'check-circle-fill';
                $status_text = 'Terverifikasi';
                break;
            case 'ditolak':
                $status_class = 'text-danger';
                $status_icon = 'x-circle-fill';
                $status_text = 'Ditolak';
                break;
        }
        ?>
        <i class="bi bi-<?= $status_icon; ?> <?= $status_class; ?> me-2" style="font-size: 1.5rem;"></i>
        <div>
            <strong class="<?= $status_class; ?>"><?= $status_text; ?></strong>
            <?php if ($vendor->status_verifikasi == 'menunggu'): ?>
                <br><small class="text-muted">Profil Anda sedang ditinjau oleh admin</small>
            <?php elseif ($vendor->status_verifikasi == 'terverifikasi'): ?>
                <br><small class="text-muted">Anda dapat menerima pesanan dari customer</small>
            <?php elseif ($vendor->status_verifikasi == 'ditolak'): ?>
                <br><small class="text-muted">Silakan perbaiki profil dan ajukan ulang</small>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php else: ?>
<div class="card-glass p-4 text-center">
    <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: var(--text-secondary);"></i>
    <h5 class="mt-3 text-muted">Profil Vendor Tidak Ditemukan</h5>
    <p class="text-muted">Silakan ajukan menjadi vendor terlebih dahulu.</p>
    <a href="<?= base_url('vendor/apply'); ?>" class="btn btn-primary">
        <i class="bi bi-plus me-1"></i>Ajukan Jadi Vendor
    </a>
</div>
<?php endif; ?>

<style>
.form-label {
    font-weight: 600;
    color: var(--text-primary);
}

.form-control, .form-select {
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    padding: 0.75rem;
}

.form-control:focus, .form-select:focus {
    border-color: var(--accent-pink);
    box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.25);
}

.input-group-text {
    background: var(--glass-bg);
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-right: none;
}
</style>