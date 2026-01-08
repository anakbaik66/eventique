<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-star-fill me-2"></i>Review Saya
    </h1>
    <p class="page-subtitle">Kelola review dan rating untuk vendor yang telah digunakan</p>
</div>

<!-- Review Statistics -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <h6 class="opacity-75">Total Review</h6>
            <h4><?= count($reviews); ?></h4>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card secondary">
            <h6 class="opacity-75">Dapat Direview</h6>
            <h4><?= count($completed_requests); ?></h4>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card" style="background: var(--primary-green-gradient);">
            <h6 class="opacity-75">Rating Rata-rata</h6>
            <h4>
                <?php 
                $avg_rating = count($reviews) > 0 ? array_sum(array_column($reviews, 'rating')) / count($reviews) : 0;
                echo number_format($avg_rating, 1);
                ?>
                <i class="bi bi-star-fill" style="font-size: 0.8rem;"></i>
            </h4>
        </div>
    </div>
</div>

<!-- Pending Reviews -->
<?php if (!empty($completed_requests)): ?>
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-clock me-2"></i>Menunggu Review</h5>
    <p class="text-muted mb-3">Vendor berikut telah menyelesaikan layanan dan menunggu review dari Anda:</p>
    
    <div class="row">
        <?php foreach ($completed_requests as $request): ?>
            <div class="col-md-6 mb-3">
                <div class="pending-review-card p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-1"><?= htmlspecialchars($request->vendor_name); ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($request->layanan_diminta); ?></small>
                        </div>
                        <span class="badge badge-gradient">Selesai</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">
                            <i class="bi bi-calendar me-1"></i><?= date('d M Y', strtotime($request->tanggal_acara)); ?>
                            <i class="bi bi-currency-dollar ms-2 me-1"></i>Rp <?= number_format($request->budget_estimasi, 0, ',', '.'); ?>
                        </small>
                    </div>
                    <button class="btn btn-gradient btn-sm w-100" onclick="reviewVendor(<?= $request->vendor_id; ?>, <?= $request->request_id; ?>)">
                        <i class="bi bi-star me-1"></i>Beri Review
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- My Reviews -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-ul me-2"></i>Review yang Telah Diberikan</h5>
    
    <?php if (empty($reviews)): ?>
        <div class="text-center py-5">
            <i class="bi bi-star" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada review yang diberikan</p>
            <p class="text-muted">Gunakan layanan vendor dan berikan review untuk membantu customer lain</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($reviews as $review): ?>
                <div class="col-md-6 mb-4">
                    <div class="review-card p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="mb-1"><?= htmlspecialchars($review->vendor_name); ?></h6>
                                <small class="text-muted"><?= htmlspecialchars($review->kategori_layanan); ?></small>
                            </div>
                            <div class="text-end">
                                <div class="rating-display mb-1">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $review->rating ? '-fill' : ''; ?>" style="color: #ffc107;"></i>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted"><?= date('d M Y', strtotime($review->tanggal_review)); ?></small>
                            </div>
                        </div>
                        
                        <div class="review-content">
                            <p class="mb-0"><?= nl2br(htmlspecialchars($review->komentar)); ?></p>
                        </div>
                        
                        <div class="review-actions mt-3">
                            <button class="btn btn-outline-danger btn-sm" onclick="deleteReview(<?= $review->review_id; ?>)">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Beri Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="reviewModalBody">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
.pending-review-card {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(255, 107, 157, 0.2);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.pending-review-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 157, 0.15);
}

.review-card {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.review-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.rating-display {
    font-size: 1.1rem;
}

.review-content {
    background: rgba(0, 0, 0, 0.02);
    padding: 1rem;
    border-radius: 8px;
    border-left: 3px solid var(--accent-pink);
}
</style>

<script>
function reviewVendor(vendorId, requestId) {
    fetch(BASE_URL + 'review/form/' + vendorId + '/' + requestId)
    .then(response => response.text())
    .then(html => {
        document.getElementById('reviewModalBody').innerHTML = html;
        new bootstrap.Modal(document.getElementById('reviewModal')).show();
    })
    .catch(error => {
        showAlert('error', 'Gagal memuat form review');
    });
}

function deleteReview(reviewId) {
    if (confirm('Hapus review ini? Tindakan ini tidak dapat dibatalkan.')) {
        fetch(BASE_URL + 'review/delete/' + reviewId, {
            method: 'POST'
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                showAlert('error', 'Gagal menghapus review');
            }
        })
        .catch(error => {
            showAlert('error', 'Terjadi kesalahan');
        });
    }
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