<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-gear me-2"></i>Kelola Gallery
    </h1>
    <p class="page-subtitle">Moderasi dan persetujuan inspirasi dari vendor</p>
</div>

<!-- Filter Tabs -->
<div class="card-glass p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div class="btn-group" role="group">
            <a href="<?= base_url('gallery/manage?status=menunggu'); ?>" 
               class="btn <?= ($status_filter == 'menunggu') ? 'btn-gradient' : 'btn-outline-primary'; ?>">
                <i class="bi bi-clock me-1"></i>Menunggu Review
            </a>
            <a href="<?= base_url('gallery/manage?status=disetujui'); ?>" 
               class="btn <?= ($status_filter == 'disetujui') ? 'btn-gradient' : 'btn-outline-success'; ?>">
                <i class="bi bi-check-circle me-1"></i>Disetujui
            </a>
            <a href="<?= base_url('gallery/manage?status=ditolak'); ?>" 
               class="btn <?= ($status_filter == 'ditolak') ? 'btn-gradient' : 'btn-outline-danger'; ?>">
                <i class="bi bi-x-circle me-1"></i>Ditolak
            </a>
        </div>
        <div>
            <a href="<?= base_url('gallery'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Gallery
            </a>
        </div>
    </div>
</div>

<!-- Gallery Items -->
<div class="row">
    <?php if (empty($galleries)): ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
                <p class="mt-3 text-muted">
                    <?php if ($status_filter == 'menunggu'): ?>
                        Tidak ada inspirasi yang menunggu review
                    <?php elseif ($status_filter == 'disetujui'): ?>
                        Belum ada inspirasi yang disetujui
                    <?php else: ?>
                        Belum ada inspirasi yang ditolak
                    <?php endif; ?>
                </p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($galleries as $gallery): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="gallery-manage-card">
                    <div class="gallery-image">
                        <img src="<?= base_url($gallery->gambar_url); ?>" alt="<?= htmlspecialchars($gallery->judul); ?>" loading="lazy">
                        <div class="status-badge status-<?= $gallery->status_verifikasi; ?>">
                            <?php
                            $status_icons = array(
                                'menunggu' => 'bi-clock',
                                'disetujui' => 'bi-check-circle',
                                'ditolak' => 'bi-x-circle'
                            );
                            $icon = isset($status_icons[$gallery->status_verifikasi]) ? $status_icons[$gallery->status_verifikasi] : 'bi-question-circle';
                            ?>
                            <i class="bi <?= $icon; ?>"></i>
                        </div>
                    </div>
                    <div class="gallery-info p-3">
                        <h6 class="gallery-title mb-2"><?= htmlspecialchars($gallery->judul); ?></h6>
                        
                        <div class="mb-2">
                            <?php if (!empty($gallery->kategori)): ?>
                                <span class="badge badge-gradient me-2"><?= htmlspecialchars($gallery->kategori); ?></span>
                            <?php endif; ?>
                            <span class="badge bg-secondary"><?= ucfirst($gallery->status_verifikasi); ?></span>
                        </div>
                        
                        <?php if (!empty($gallery->deskripsi)): ?>
                            <p class="gallery-desc text-muted small mb-2"><?= htmlspecialchars(substr($gallery->deskripsi, 0, 100)); ?><?= strlen($gallery->deskripsi) > 100 ? '...' : ''; ?></p>
                        <?php endif; ?>
                        
                        <div class="uploader-info mb-3">
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>Oleh: <?= htmlspecialchars($gallery->uploader_name ?: 'Admin'); ?>
                            </small>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="gallery-actions">
                            <?php if ($gallery->status_verifikasi == 'menunggu'): ?>
                                <div class="btn-group w-100">
                                    <button class="btn btn-success btn-sm" onclick="approveGallery(<?= $gallery->gallery_id; ?>)">
                                        <i class="bi bi-check me-1"></i>Setujui
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="rejectGallery(<?= $gallery->gallery_id; ?>)">
                                        <i class="bi bi-x me-1"></i>Tolak
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-outline-primary btn-sm" onclick="viewGallery(<?= $gallery->gallery_id; ?>)">
                                        <i class="bi bi-eye me-1"></i>Lihat
                                    </button>
                                    <?php if ($gallery->status_verifikasi == 'ditolak'): ?>
                                        <button class="btn btn-success btn-sm" onclick="approveGallery(<?= $gallery->gallery_id; ?>)">
                                            <i class="bi bi-check me-1"></i>Setujui
                                        </button>
                                    <?php elseif ($gallery->status_verifikasi == 'disetujui'): ?>
                                        <button class="btn btn-warning btn-sm" onclick="rejectGallery(<?= $gallery->gallery_id; ?>)">
                                            <i class="bi bi-x me-1"></i>Tolak
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Gallery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Inspirasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="galleryModalBody">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
.gallery-manage-card {
    background: var(--glass-bg);
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.gallery-manage-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

.gallery-image {
    position: relative;
    height: 180px;
    overflow: hidden;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.status-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
}

.status-badge.status-menunggu {
    background: #fbbf24;
}

.status-badge.status-disetujui {
    background: #10b981;
}

.status-badge.status-ditolak {
    background: #ef4444;
}

.gallery-title {
    font-weight: 600;
    color: var(--text-primary);
}

.gallery-desc {
    line-height: 1.4;
}

.gallery-info {
    background: rgba(255, 255, 255, 0.95);
}

.uploader-info {
    border-top: 1px solid rgba(0, 0, 0, 0.1);
    padding-top: 0.5rem;
}

.gallery-actions .btn {
    font-size: 0.875rem;
}
</style>

<script>
function approveGallery(galleryId) {
    if (confirm('Setujui inspirasi ini untuk ditampilkan di gallery?')) {
        fetch(BASE_URL + 'gallery/approve/' + galleryId, {
            method: 'POST'
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                showAlert('error', 'Gagal menyetujui inspirasi');
            }
        })
        .catch(error => {
            showAlert('error', 'Terjadi kesalahan');
        });
    }
}

function rejectGallery(galleryId) {
    if (confirm('Tolak inspirasi ini? Inspirasi akan disembunyikan dari gallery.')) {
        fetch(BASE_URL + 'gallery/reject/' + galleryId, {
            method: 'POST'
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                showAlert('error', 'Gagal menolak inspirasi');
            }
        })
        .catch(error => {
            showAlert('error', 'Terjadi kesalahan');
        });
    }
}

function viewGallery(galleryId) {
    fetch(BASE_URL + 'gallery/detail/' + galleryId)
    .then(response => response.text())
    .then(html => {
        document.getElementById('galleryModalBody').innerHTML = html;
        new bootstrap.Modal(document.getElementById('galleryModal')).show();
    })
    .catch(error => {
        showAlert('error', 'Gagal memuat detail');
    });
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    
    const container = document.querySelector('.page-header');
    container.insertAdjacentHTML('afterend', alertHtml);
    
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 3000);
}
</script>