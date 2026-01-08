<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-heart-fill me-2"></i>Inspirasi Favorit
    </h1>
    <p class="page-subtitle">Koleksi inspirasi yang Anda sukai</p>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="<?= base_url('gallery'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Gallery
        </a>
    </div>
    <div>
        <span class="text-muted"><?= count($favorites); ?> inspirasi favorit</span>
    </div>
</div>

<!-- Favorites Grid -->
<div class="row">
    <?php if (empty($favorites)): ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-heart" style="font-size: 4rem; opacity: 0.3;"></i>
                <p class="mt-3 text-muted">Belum ada inspirasi favorit</p>
                <p class="text-muted">Jelajahi gallery dan tambahkan inspirasi yang Anda sukai</p>
                <a href="<?= base_url('gallery'); ?>" class="btn btn-gradient mt-2">
                    <i class="bi bi-images me-1"></i>Jelajahi Gallery
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($favorites as $gallery): ?>
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="gallery-card">
                    <div class="gallery-image">
                        <img src="<?= base_url($gallery->gambar_url); ?>" alt="<?= htmlspecialchars($gallery->judul); ?>" loading="lazy">
                        <div class="gallery-overlay">
                            <div class="gallery-actions">
                                <button class="btn btn-sm btn-danger" onclick="removeFromFavorite(<?= $gallery->gallery_id; ?>)" title="Hapus dari Favorit">
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-light" onclick="viewGallery(<?= $gallery->gallery_id; ?>)" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-info p-3">
                        <h6 class="gallery-title mb-2"><?= htmlspecialchars($gallery->judul); ?></h6>
                        <?php if (!empty($gallery->kategori)): ?>
                            <span class="badge badge-gradient mb-2"><?= htmlspecialchars($gallery->kategori); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($gallery->deskripsi)): ?>
                            <p class="gallery-desc text-muted small mb-2"><?= htmlspecialchars(substr($gallery->deskripsi, 0, 80)); ?><?= strlen($gallery->deskripsi) > 80 ? '...' : ''; ?></p>
                        <?php endif; ?>
                        <small class="text-muted">
                            <i class="bi bi-person me-1"></i><?= htmlspecialchars($gallery->uploader_name ?: 'Admin'); ?>
                        </small>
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
                <h5 class="modal-title" id="galleryModalTitle">Detail Inspirasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="galleryModalBody">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
.gallery-card {
    background: var(--glass-bg);
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.gallery-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-card:hover .gallery-image img {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-card:hover .gallery-overlay {
    opacity: 1;
}

.gallery-actions {
    display: flex;
    gap: 0.5rem;
}

.gallery-title {
    font-weight: 600;
    color: var(--text-primary);
}

.gallery-desc {
    line-height: 1.4;
}

.gallery-info {
    background: rgba(255, 255, 255, 0.9);
}
</style>

<script>
function removeFromFavorite(galleryId) {
    if (confirm('Hapus inspirasi ini dari favorit?')) {
        fetch(BASE_URL + 'gallery/remove_favorite/' + galleryId, {
            method: 'POST'
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                showAlert('error', 'Gagal menghapus dari favorit');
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