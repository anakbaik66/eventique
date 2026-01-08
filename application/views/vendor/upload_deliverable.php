<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-upload me-2"></i>Unggah Deliverable
    </h1>
    <p class="page-subtitle">Unggah file hasil pekerjaan untuk event</p>
</div>

<?php if (isset($event) && $event): ?>
<div class="card-glass p-4 mb-4">
    <h5 class="mb-3">
        <i class="bi bi-info-circle me-2"></i>Informasi Event
    </h5>
    <div class="event-info">
        <div class="info-item mb-2">
            <strong>Nama Event:</strong> <?= htmlspecialchars($event->nama_event); ?>
        </div>
        <div class="info-item mb-2">
            <strong>Tanggal:</strong> <?= date('d F Y', strtotime($event->tanggal_event)); ?>
        </div>
        <?php if (!empty($event->lokasi_event)): ?>
        <div class="info-item mb-2">
            <strong>Lokasi:</strong> <?= htmlspecialchars($event->lokasi_event); ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div class="card-glass p-4 mb-4">
    <h5 class="mb-3">
        <i class="bi bi-cloud-upload me-2"></i>Upload File
    </h5>
    
    <?= form_open_multipart('vendor/upload_deliverable/' . ($event_id ?: '')) ?>
        <div class="mb-3">
            <label class="form-label">Pilih File Deliverable</label>
            <input type="file" name="deliverable" class="form-control" required>
            <div class="form-text">
                Format yang diizinkan: JPG, PNG, PDF, DOC, DOCX, ZIP. Maksimal 10MB.
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-upload me-1"></i>Unggah File
            </button>
            <a href="<?= base_url('vendor/orders'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    <?= form_close(); ?>
</div>

<div class="card-glass p-4">
    <h6 class="mb-3">
        <i class="bi bi-lightbulb me-2"></i>Tips Upload
    </h6>
    <ul class="list-unstyled mb-0">
        <li class="mb-2">
            <i class="bi bi-check-circle text-success me-2"></i>
            Pastikan file dalam format yang benar
        </li>
        <li class="mb-2">
            <i class="bi bi-check-circle text-success me-2"></i>
            Beri nama file yang jelas dan deskriptif
        </li>
        <li class="mb-2">
            <i class="bi bi-check-circle text-success me-2"></i>
            Periksa kualitas file sebelum upload
        </li>
        <li>
            <i class="bi bi-check-circle text-success me-2"></i>
            File akan disimpan dengan aman di server
        </li>
    </ul>
</div>

<style>
.info-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.info-item:last-child {
    border-bottom: none;
}

.form-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-top: 0.25rem;
}
</style>
