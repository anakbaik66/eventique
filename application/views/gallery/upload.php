<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-cloud-upload me-2"></i>Upload Inspirasi
    </h1>
    <p class="page-subtitle">Bagikan inspirasi tema dan dekorasi untuk komunitas</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-glass p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Form Upload Inspirasi</h5>
                <a href="<?= base_url('gallery'); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <?= form_open_multipart('gallery/upload'); ?>
                <div class="mb-3">
                    <label class="form-label">Judul Inspirasi <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul inspirasi" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Wedding">Wedding</option>
                            <option value="Birthday">Birthday</option>
                            <option value="Corporate">Corporate</option>
                            <option value="Graduation">Graduation</option>
                            <option value="Anniversary">Anniversary</option>
                            <option value="Baby Shower">Baby Shower</option>
                            <option value="Engagement">Engagement</option>
                            <option value="Outdoor">Outdoor</option>
                            <option value="Indoor">Indoor</option>
                            <option value="Minimalist">Minimalist</option>
                            <option value="Elegant">Elegant</option>
                            <option value="Rustic">Rustic</option>
                            <option value="Modern">Modern</option>
                            <option value="Traditional">Traditional</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gambar Inspirasi <span class="text-danger">*</span></label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 5MB</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsikan inspirasi ini (opsional)"></textarea>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Catatan:</strong>
                    <?php if ($user['peran'] == 'admin'): ?>
                        Sebagai admin, inspirasi Anda akan langsung disetujui dan tampil di gallery.
                    <?php else: ?>
                        Inspirasi yang Anda upload akan direview oleh admin terlebih dahulu sebelum tampil di gallery.
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('gallery'); ?>" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-cloud-upload me-1"></i>Upload Inspirasi
                    </button>
                </div>
            <?= form_close(); ?>
        </div>

        <!-- Upload Guidelines -->
        <div class="card-glass p-4 mt-4">
            <h6 class="mb-3"><i class="bi bi-lightbulb me-2"></i>Panduan Upload</h6>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-success">✓ Yang Dianjurkan:</h6>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Foto berkualitas tinggi dan jelas</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Pencahayaan yang baik</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Komposisi yang menarik</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Tema yang unik dan inspiratif</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Deskripsi yang informatif</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="text-danger">✗ Yang Dihindari:</h6>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Foto buram atau gelap</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Konten yang tidak pantas</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Hak cipta orang lain</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Watermark atau logo lain</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Duplikasi konten</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-control:focus {
    border-color: var(--accent-pink);
    box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.25);
}

.form-select:focus {
    border-color: var(--accent-pink);
    box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.25);
}

.alert-info {
    background: rgba(13, 202, 240, 0.1);
    border: 1px solid rgba(13, 202, 240, 0.2);
    color: var(--text-primary);
}
</style>

<script>
// Preview image before upload
document.querySelector('input[name="gambar"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Check file size (5MB = 5 * 1024 * 1024 bytes)
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file terlalu besar. Maksimal 5MB.');
            this.value = '';
            return;
        }
        
        // Check file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
            this.value = '';
            return;
        }
        
        // Show preview (optional)
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add image preview here if needed
            console.log('Image loaded successfully');
        };
        reader.readAsDataURL(file);
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const judul = document.querySelector('input[name="judul"]').value.trim();
    const kategori = document.querySelector('select[name="kategori"]').value;
    const gambar = document.querySelector('input[name="gambar"]').files[0];
    
    if (!judul) {
        alert('Judul inspirasi harus diisi');
        e.preventDefault();
        return;
    }
    
    if (!kategori) {
        alert('Kategori harus dipilih');
        e.preventDefault();
        return;
    }
    
    if (!gambar) {
        alert('Gambar inspirasi harus dipilih');
        e.preventDefault();
        return;
    }
});
</script>