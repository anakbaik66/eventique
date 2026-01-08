<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-send me-2"></i>Request Vendor Saya
    </h1>
    <p class="page-subtitle">Lihat status permintaan layanan vendor Anda</p>
</div>

<!-- Request Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h6 class="opacity-75">Total Request</h6>
            <h4><?= count($requests); ?></h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card secondary">
            <h6 class="opacity-75">Menunggu</h6>
            <h4><?= count(array_filter($requests, function($r) { return $r->status_request == 'menunggu'; })); ?></h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: var(--primary-green-gradient);">
            <h6 class="opacity-75">Disetujui</h6>
            <h4><?= count(array_filter($requests, function($r) { return $r->status_request == 'disetujui'; })); ?></h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <h6 class="opacity-75">Selesai</h6>
            <h4><?= count(array_filter($requests, function($r) { return $r->status_request == 'selesai'; })); ?></h4>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card-glass p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-0">Aksi Cepat</h6>
        </div>
        <div class="btn-group">
            <a href="<?= base_url('vendor'); ?>" class="btn btn-gradient">
                <i class="bi bi-plus-circle me-1"></i>Request Vendor Baru
            </a>
            <a href="<?= base_url('review/my_reviews'); ?>" class="btn btn-outline-primary">
                <i class="bi bi-star me-1"></i>Review Saya
            </a>
        </div>
    </div>
</div>

<!-- Requests List -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-ul me-2"></i>Daftar Request</h5>
    
    <?php if (empty($requests)): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada request vendor</p>
            <a href="<?= base_url('vendor'); ?>" class="btn btn-gradient mt-2">
                <i class="bi bi-plus-circle me-1"></i>Buat Request Pertama
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Vendor</th>
                        <th>Layanan</th>
                        <th>Budget</th>
                        <th>Tanggal Acara</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong><?= htmlspecialchars($request->vendor_name); ?></strong>
                                    <?php if (!empty($request->kategori_layanan)): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($request->kategori_layanan); ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($request->layanan_diminta); ?></td>
                            <td>Rp <?= number_format($request->budget_estimasi, 0, ',', '.'); ?></td>
                            <td><?= date('d M Y', strtotime($request->tanggal_acara)); ?></td>
                            <td>
                                <?php
                                $status_classes = array(
                                    'menunggu' => 'badge-warning-custom',
                                    'disetujui' => 'badge-success-custom',
                                    'ditolak' => 'badge-danger',
                                    'selesai' => 'badge-gradient'
                                );
                                $class = isset($status_classes[$request->status_request]) ? $status_classes[$request->status_request] : 'badge-secondary';
                                ?>
                                <span class="badge <?= $class; ?>"><?= ucfirst($request->status_request); ?></span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" onclick="viewRequest(<?= $request->request_id; ?>)" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    
                                    <?php if ($request->status_request == 'disetujui' && !empty($request->vendor_whatsapp)): ?>
                                        <?php
                                        $whatsapp_message = urlencode("Halo, saya tertarik dengan layanan {$request->layanan_diminta} untuk acara pada " . date('d M Y', strtotime($request->tanggal_acara)) . ". Budget estimasi: Rp " . number_format($request->budget_estimasi, 0, ',', '.'));
                                        $whatsapp_url = "https://wa.me/{$request->vendor_whatsapp}?text={$whatsapp_message}";
                                        ?>
                                        <a href="<?= $whatsapp_url; ?>" target="_blank" class="btn btn-success btn-sm" title="Hubungi via WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($request->status_request == 'selesai'): ?>
                                        <?php if (!$request->already_reviewed): ?>
                                            <button class="btn btn-warning btn-sm" onclick="reviewVendor(<?= $request->vendor_id; ?>, <?= $request->request_id; ?>)" title="Beri Review">
                                                <i class="bi bi-star"></i>
                                            </button>
                                        <?php else: ?>
                                            <span class="badge bg-success">Sudah Direview</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Request Detail Modal -->
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="requestModalBody">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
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

<script>
function viewRequest(requestId) {
    fetch(BASE_URL + 'vendor_request/detail/' + requestId)
    .then(response => response.text())
    .then(html => {
        document.getElementById('requestModalBody').innerHTML = html;
        new bootstrap.Modal(document.getElementById('requestModal')).show();
    })
    .catch(error => {
        showAlert('error', 'Gagal memuat detail request');
    });
}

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