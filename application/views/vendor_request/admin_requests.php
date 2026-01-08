<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-clipboard-check me-2"></i>Kelola Request Vendor
    </h1>
    <p class="page-subtitle">Monitor dan kelola semua permintaan layanan vendor</p>
</div>

<!-- Request Statistics -->
<div class="row mb-4">
    <div class="col-md-2 mb-3">
        <div class="stat-card">
            <h6 class="opacity-75">Total Request</h6>
            <h4><?= $stats['total']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff8fab 100%);">
            <h6 class="opacity-75">Menunggu</h6>
            <h4><?= $stats['menunggu']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: var(--primary-green-gradient);">
            <h6 class="opacity-75">Disetujui</h6>
            <h4><?= $stats['disetujui']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #f5576c 100%);">
            <h6 class="opacity-75">Ditolak</h6>
            <h4><?= $stats['ditolak']; ?></h4>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <h6 class="opacity-75">Selesai</h6>
            <h4><?= $stats['selesai']; ?></h4>
        </div>
    </div>
</div>

<!-- Requests List -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-ul me-2"></i>Semua Request Vendor</h5>
    
    <?php if (empty($requests)): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada request vendor</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Vendor</th>
                        <th>Layanan</th>
                        <th>Budget</th>
                        <th>Tanggal Acara</th>
                        <th>Status</th>
                        <th>Tanggal Request</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong><?= htmlspecialchars($request->customer_name); ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($request->customer_email); ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?= htmlspecialchars($request->vendor_name); ?></strong>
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
                            <td><?= date('d M Y H:i', strtotime($request->tanggal_request)); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" onclick="viewRequest(<?= $request->request_id; ?>)" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="<?= base_url('vendor_request/admin_delete/' . $request->request_id); ?>" 
                                       class="btn btn-outline-danger" 
                                       onclick="return confirm('Hapus request ini? Tindakan tidak dapat dibatalkan.')" 
                                       title="Hapus Request">
                                        <i class="bi bi-trash"></i>
                                    </a>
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

<style>
.stat-card {
    background: var(--primary-gradient);
    border-radius: 16px;
    padding: 1.5rem;
    color: white;
    text-align: center;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-card h6 {
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.stat-card h4 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0;
}
</style>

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