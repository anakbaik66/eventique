<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-star-fill me-2"></i>Review Vendor
    </h1>
    <p class="page-subtitle">Review dan rating yang diterima dari customer</p>
</div>

<!-- Review Statistics -->
<div class="row mb-4">
    <div class="col-md-2 mb-3">
        <div class="stat-card">
            <h6 class="opacity-75">Total Review</h6>
            <h4><?= $stats['total_reviews']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card secondary">
            <h6 class="opacity-75">Rating Rata-rata</h6>
            <h4>
                <?= $stats['avg_rating']; ?>
                <i class="bi bi-star-fill" style="font-size: 0.8rem;"></i>
            </h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff8fab 100%);">
            <h6 class="opacity-75">5 Bintang</h6>
            <h4><?= $stats['rating_5']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <h6 class="opacity-75">4 Bintang</h6>
            <h4><?= $stats['rating_4']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);">
            <h6 class="opacity-75">3 Bintang</h6>
            <h4><?= $stats['rating_3']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #fd7e14 0%, #e83e8c 100%);">
            <h6 class="opacity-75">≤2 Bintang</h6>
            <h4><?= $stats['rating_2'] + $stats['rating_1']; ?></h4>
        </div>
    </div>
</div>

<!-- Rating Distribution -->
<?php if ($stats['total_reviews'] > 0): ?>
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-bar-chart me-2"></i>Distribusi Rating</h5>
    
    <div class="rating-distribution">
        <?php for ($i = 5; $i >= 1; $i--): ?>
            <?php 
            $count = $stats['rating_' . $i];
            $percentage = $stats['total_reviews'] > 0 ? ($count / $stats['total_reviews']) * 100 : 0;
            ?>
            <div class="rating-row mb-2">
                <div class="d-flex align-items-center">
                    <div class="rating-label me-3" style="width: 80px;">
                        <?= $i; ?> <i class="bi bi-star-fill text-warning"></i>
                    </div>
                    <div class="progress flex-grow-1 me-3" style="height: 20px;">
                        <div class="progress-bar bg-warning" style="width: <?= $percentage; ?>%"></div>
                    </div>
                    <div class="rating-count" style="width: 40px;">
                        <?= $count; ?>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>

<!-- Reviews List -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-chat-quote me-2"></i>Review dari Customer</h5>
    
    <?php if (empty($reviews)): ?>
        <div class="text-center py-5">
            <i class="bi bi-star" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada review dari customer</p>
            <p class="text-muted">Berikan layanan terbaik untuk mendapatkan review positif</p>
        </div>
    <?php else: ?>
        <div class="reviews-container">
            <?php foreach ($reviews as $review): ?>
                <div class="review-item p-4 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="customer-info">
                            <h6 class="mb-1"><?= htmlspecialchars($review->customer_name); ?></h6>
                            <small class="text-muted"><?= date('d M Y', strtotime($review->tanggal_review)); ?></small>
                        </div>
                        <div class="rating-display">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?= $i <= $review->rating ? '-fill' : ''; ?>" style="color: #ffc107;"></i>
                            <?php endfor; ?>
                            <span class="ms-2 badge badge-gradient"><?= $review->rating; ?>/5</span>
                        </div>
                    </div>
                    
                    <div class="review-content">
                        <p class="mb-0"><?= nl2br(htmlspecialchars($review->komentar)); ?></p>
                    </div>
                    
                    <?php if ($review->rating >= 4): ?>
                        <div class="mt-2">
                            <span class="badge bg-success">
                                <i class="bi bi-hand-thumbs-up me-1"></i>Review Positif
                            </span>
                        </div>
                    <?php elseif ($review->rating <= 2): ?>
                        <div class="mt-2">
                            <span class="badge bg-warning">
                                <i class="bi bi-exclamation-triangle me-1"></i>Perlu Perbaikan
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.rating-distribution {
    max-width: 600px;
}

.rating-row {
    display: flex;
    align-items: center;
}

.rating-label {
    font-weight: 600;
    color: var(--text-primary);
}

.rating-count {
    font-weight: 600;
    color: var(--text-secondary);
    text-align: right;
}

.review-item {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.review-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.customer-info h6 {
    color: var(--text-primary);
    font-weight: 600;
}

.rating-display {
    font-size: 1.1rem;
}

.review-content {
    background: rgba(0, 0, 0, 0.02);
    padding: 1rem;
    border-radius: 8px;
    border-left: 3px solid var(--accent-pink);
    font-style: italic;
}

.reviews-container {
    max-height: 800px;
    overflow-y: auto;
}

.reviews-container::-webkit-scrollbar {
    width: 6px;
}

.reviews-container::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 3px;
}

.reviews-container::-webkit-scrollbar-thumb {
    background: var(--accent-pink);
    border-radius: 3px;
}
</style>

<script>
// Auto-refresh every 30 seconds to check for new reviews
setInterval(function() {
    // You can add AJAX refresh logic here if needed
}, 30000);

// Smooth scroll for long review lists
document.addEventListener('DOMContentLoaded', function() {
    const reviewsContainer = document.querySelector('.reviews-container');
    if (reviewsContainer && reviewsContainer.scrollHeight > reviewsContainer.clientHeight) {
        // Add scroll indicator
        const scrollIndicator = document.createElement('div');
        scrollIndicator.className = 'text-center mt-2';
        scrollIndicator.innerHTML = '<small class="text-muted"><i class="bi bi-arrow-down"></i> Scroll untuk melihat review lainnya</small>';
        reviewsContainer.parentNode.insertBefore(scrollIndicator, reviewsContainer.nextSibling);
    }
});
</script>