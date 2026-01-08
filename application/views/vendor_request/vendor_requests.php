<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-inbox me-2"></i>Request Masuk
    </h1>
    <p class="page-subtitle">Kelola permintaan layanan dari customer</p>
</div>

<!-- Request Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h6 class="opacity-75">Total Request</h6>
            <h4><?= isset($requests) ? count($requests) : 0; ?></h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card secondary">
            <h6 class="opacity-75">Menunggu</h6>
            <h4><?= isset($requests) ? count(array_filter($requests, function($r) { return $r->status_request == 'menunggu'; })) : 0; ?></h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: var(--primary-green-gradient);">
            <h6 class="opacity-75">Disetujui</h6>
            <h4><?= isset($requests) ? count(array_filter($requests, function($r) { return $r->status_request == 'disetujui'; })) : 0; ?></h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <h6 class="opacity-75">Selesai</h6>
            <h4><?= isset($requests) ? count(array_filter($requests, function($r) { return $r->status_request == 'selesai'; })) : 0; ?></h4>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="card-glass p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div class="btn-group" role="group">
            <button class="btn btn-gradient" onclick="filterRequests('all')">
                <i class="bi bi-list me-1"></i>Semua
            </button>
            <button class="btn btn-outline-warning" onclick="filterRequests('menunggu')">
                <i class="bi bi-clock me-1"></i>Menunggu
            </button>
            <button class="btn btn-outline-success" onclick="filterRequests('disetujui')">
                <i class="bi bi-check-circle me-1"></i>Disetujui
            </button>
            <button class="btn btn-outline-primary" onclick="filterRequests('selesai')">
                <i class="bi bi-check2-all me-1"></i>Selesai
            </button>
        </div>
        <div>
            <a href="<?= base_url('review/vendor_reviews'); ?>" class="btn btn-outline-primary">
                <i class="bi bi-star me-1"></i>Lihat Review
            </a>
        </div>
    </div>
</div>

<!-- Requests List -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-ul me-2"></i>Daftar Request</h5>
    
    <?php if (!isset($requests) || empty($requests)): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada request masuk</p>
            <p class="text-muted">Customer akan mengirim request layanan kepada Anda</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom" id="requestsTable">
                <thead>
                    <tr>
                        <th>Customer</th>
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
                        <tr data-status="<?= $request->status_request; ?>">
                            <td>
                                <div>
                                    <strong><?= htmlspecialchars($request->customer_name); ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($request->customer_email); ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?= htmlspecialchars($request->layanan_diminta); ?></strong>
                                    <?php if (!empty($request->nama_event)): ?>
                                        <br><small class="text-muted">Event: <?= htmlspecialchars($request->nama_event); ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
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
                                    
                                    <?php if ($request->status_request == 'menunggu'): ?>
                                        <button class="btn btn-success btn-sm" onclick="approveRequest(<?= $request->request_id; ?>)" title="Setujui Request">
                                            <i class="bi bi-check-circle me-1"></i>Setujui
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="rejectRequest(<?= $request->request_id; ?>)" title="Tolak Request">
                                            <i class="bi bi-x-circle me-1"></i>Tolak
                                        </button>
                                    <?php elseif ($request->status_request == 'disetujui'): ?>
                                        <button class="btn btn-primary btn-sm" onclick="completeRequest(<?= $request->request_id; ?>)" title="Tandai Selesai">
                                            <i class="bi bi-check2-all me-1"></i>Selesai
                                        </button>
                                        <span class="badge bg-info">Menunggu Customer</span>
                                    <?php elseif ($request->status_request == 'selesai'): ?>
                                        <span class="badge bg-success">Layanan Selesai</span>
                                    <?php elseif ($request->status_request == 'ditolak'): ?>
                                        <span class="badge bg-secondary">Request Ditolak</span>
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

<!-- Action Modal -->
<div class="modal fade" id="actionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="actionModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="actionModalBody">
                    <!-- Content will be loaded here -->
                </div>
                <div class="mt-3">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea id="catatanVendor" class="form-control" rows="3" placeholder="Tambahkan catatan untuk customer..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-gradient" id="confirmActionBtn">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentRequestId = null;
let currentAction = null;

function filterRequests(status) {
    const rows = document.querySelectorAll('#requestsTable tbody tr');
    rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update active button
    document.querySelectorAll('.btn-group button').forEach(btn => {
        btn.classList.remove('btn-gradient');
        btn.classList.add('btn-outline-primary');
    });
    event.target.classList.remove('btn-outline-primary');
    event.target.classList.add('btn-gradient');
}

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

function approveRequest(requestId) {
    currentRequestId = requestId;
    currentAction = 'approve';
    
    document.getElementById('actionModalTitle').textContent = 'Setujui Request';
    document.getElementById('actionModalBody').innerHTML = '<p>Apakah Anda yakin ingin menyetujui request ini? Customer akan dapat menghubungi Anda via WhatsApp.</p>';
    document.getElementById('confirmActionBtn').textContent = 'Setujui';
    document.getElementById('confirmActionBtn').className = 'btn btn-success';
    
    new bootstrap.Modal(document.getElementById('actionModal')).show();
}

function rejectRequest(requestId) {
    currentRequestId = requestId;
    currentAction = 'reject';
    
    document.getElementById('actionModalTitle').textContent = 'Tolak Request';
    document.getElementById('actionModalBody').innerHTML = '<p>Apakah Anda yakin ingin menolak request ini?</p>';
    document.getElementById('confirmActionBtn').textContent = 'Tolak';
    document.getElementById('confirmActionBtn').className = 'btn btn-danger';
    
    new bootstrap.Modal(document.getElementById('actionModal')).show();
}

function completeRequest(requestId) {
    currentRequestId = requestId;
    currentAction = 'complete';
    
    document.getElementById('actionModalTitle').textContent = 'Tandai Selesai';
    document.getElementById('actionModalBody').innerHTML = '<p>Tandai layanan ini sebagai selesai? Customer akan dapat memberikan review.</p>';
    document.getElementById('confirmActionBtn').textContent = 'Tandai Selesai';
    document.getElementById('confirmActionBtn').className = 'btn btn-primary';
    
    new bootstrap.Modal(document.getElementById('actionModal')).show();
}

document.getElementById('confirmActionBtn').addEventListener('click', function() {
    if (!currentRequestId || !currentAction) return;
    
    const catatan = document.getElementById('catatanVendor').value;
    const formData = new FormData();
    if (catatan) {
        formData.append('catatan_vendor', catatan);
    }
    
    fetch(BASE_URL + 'vendor_request/' + currentAction + '/' + currentRequestId, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            location.reload();
        } else {
            showAlert('error', 'Gagal memproses request');
        }
    })
    .catch(error => {
        showAlert('error', 'Terjadi kesalahan');
    });
    
    bootstrap.Modal.getInstance(document.getElementById('actionModal')).hide();
});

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