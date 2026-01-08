<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-shop me-2"></i>Ajukan Jadi Vendor
    </h1>
    <p class="page-subtitle lead-contrast">Isi data usaha Anda, permohonan akan dikirim ke admin untuk verifikasi.</p>
</div>

<!-- Status Check -->
<?php if (isset($existing) && $existing): ?>
<div class="card-glass p-4 mb-4">
    <h5 class="mb-3">
        <i class="bi bi-info-circle me-2"></i>Status Permohonan
    </h5>
    
    <?php if ($existing->status_verifikasi == 'menunggu'): ?>
        <div class="alert alert-warning">
            <i class="bi bi-clock-history me-2"></i>
            <strong>Permohonan Sedang Diproses</strong><br>
            Permohonan vendor Anda dengan nama usaha "<strong><?= htmlspecialchars($existing->nama_usaha); ?></strong>" 
            sedang dalam proses verifikasi admin. Mohon tunggu konfirmasi lebih lanjut.
        </div>
    <?php elseif ($existing->status_verifikasi == 'ditolak'): ?>
        <div class="alert alert-danger">
            <i class="bi bi-x-circle me-2"></i>
            <strong>Permohonan Ditolak</strong><br>
            Permohonan vendor sebelumnya ditolak. Anda dapat mengajukan ulang dengan memperbaiki data di bawah ini.
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Application Form -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4">
        <i class="bi bi-file-earmark-text me-2"></i>
        <?= (isset($existing) && $existing && $existing->status_verifikasi == 'ditolak') ? 'Ajukan Ulang' : 'Form Permohonan'; ?>
    </h5>
    
    <?= form_open('vendor/apply'); ?>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                <input type="text" name="nama_usaha" class="form-control" 
                       value="<?= isset($existing) && $existing ? htmlspecialchars($existing->nama_usaha) : ''; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori Layanan <span class="text-danger">*</span></label>
                <select name="kategori_layanan" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Fotografi" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Fotografi') ? 'selected' : ''; ?>>Fotografi</option>
                    <option value="Videografi" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Videografi') ? 'selected' : ''; ?>>Videografi</option>
                    <option value="Dekorasi" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Dekorasi') ? 'selected' : ''; ?>>Dekorasi</option>
                    <option value="Catering" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Catering') ? 'selected' : ''; ?>>Catering</option>
                    <option value="Entertainment" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Entertainment') ? 'selected' : ''; ?>>Entertainment</option>
                    <option value="Wedding Organizer" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Wedding Organizer') ? 'selected' : ''; ?>>Wedding Organizer</option>
                    <option value="Sound System" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Sound System') ? 'selected' : ''; ?>>Sound System</option>
                    <option value="Lainnya" <?= (isset($existing) && $existing && $existing->kategori_layanan == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga Minimal (Rp)</label>
                <input type="number" name="harga_minimal" class="form-control" min="0"
                       value="<?= isset($existing) && $existing ? $existing->harga_minimal : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kontak <span class="text-danger">*</span></label>
                <input type="text" name="kontak" class="form-control" placeholder="08xxxxxxxxxx"
                       value="<?= isset($existing) && $existing ? htmlspecialchars($existing->kontak) : ''; ?>" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" 
                          placeholder="Alamat lengkap usaha"><?= isset($existing) && $existing ? htmlspecialchars($existing->alamat) : ''; ?></textarea>
            </div>
            <div class="col-md-12 mb-4">
                <label class="form-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" class="form-control" rows="4" 
                          placeholder="Ceritakan tentang usaha Anda, layanan yang ditawarkan, pengalaman, dll."><?= isset($existing) && $existing ? htmlspecialchars($existing->deskripsi) : ''; ?></textarea>
            </div>
            <div class="col-md-12 d-flex justify-content-between">
                <a href="<?= base_url('dashboard'); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-send me-1"></i>
                    <?= (isset($existing) && $existing && $existing->status_verifikasi == 'ditolak') ? 'Ajukan Ulang' : 'Kirim Permohonan'; ?>
                </button>
            </div>
        </div>
    <?= form_close(); ?>
</div>

<!-- Information -->
<div class="card-glass p-4">
    <h6 class="mb-3">
        <i class="bi bi-lightbulb me-2"></i>Informasi Penting
    </h6>
    <ul class="list-unstyled mb-0">
        <li class="mb-2">
            <i class="bi bi-check-circle text-success me-2"></i>
            Pastikan semua data yang diisi sudah benar dan lengkap
        </li>
        <li class="mb-2">
            <i class="bi bi-check-circle text-success me-2"></i>
            Admin akan memverifikasi permohonan dalam 1-3 hari kerja
        </li>
        <li class="mb-2">
            <i class="bi bi-check-circle text-success me-2"></i>
            Anda akan mendapat notifikasi melalui email setelah verifikasi
        </li>
        <li>
            <i class="bi bi-check-circle text-success me-2"></i>
            Setelah disetujui, Anda dapat mulai menerima pesanan dari customer
        </li>
    </ul>
</div>
