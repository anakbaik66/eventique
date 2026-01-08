<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-folder2-open me-2"></i>Deliverable Saya
    </h1>
    <p class="page-subtitle lead-contrast">Daftar file yang telah Anda unggah</p>
</div>

<div class="card-glass p-4 mb-4">
    <?php if (empty($items)): ?>
        <div class="text-center py-5">
            <i class="bi bi-folder-x" style="font-size: 3rem; color: var(--text-secondary);"></i>
            <h5 class="mt-3 text-muted">Belum Ada Deliverable</h5>
            <p class="text-muted">Anda belum mengunggah file deliverable apapun.</p>
            <a href="<?= base_url('vendor/orders'); ?>" class="btn btn-primary-custom">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Pesanan
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama File</th>
                        <th>Ukuran</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-earmark me-2 text-muted"></i>
                                <div>
                                    <strong><?= htmlspecialchars($item->original_name); ?></strong>
                                    <br><small class="text-muted"><?= basename($item->filename); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">
                                <?= number_format($item->file_size / 1024, 1); ?> KB
                            </span>
                        </td>
                        <td>
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= date('d/m/Y H:i', strtotime($item->upload_date)); ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url($item->filename); ?>" 
                                   class="btn btn-outline-primary" 
                                   target="_blank" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                <a href="<?= base_url($item->filename); ?>" 
                                   class="btn btn-outline-info" 
                                   target="_blank" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <a href="<?= base_url('vendor/orders'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Pesanan
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.table th {
    border-top: none;
    font-weight: 600;
    color: var(--text-primary);
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}
</style>
