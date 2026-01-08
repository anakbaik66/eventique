<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-wallet2 me-2"></i>Detail Anggaran
    </h1>
    <p class="page-subtitle"><?= htmlspecialchars($event->nama_event); ?> - <?= date('d M Y', strtotime($event->tanggal_event)); ?></p>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="<?= base_url('budget'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <div class="btn-group">
        <?php if (!empty($approved_requests)): ?>
        <a href="<?= base_url('budget/auto_generate_from_requests/' . $event->event_id); ?>" class="btn btn-success" title="Auto-generate dari vendor yang disetujui">
            <i class="bi bi-magic me-1"></i>Auto-fill dari Vendor
        </a>
        <?php endif; ?>
        <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#addBudgetModal">
            <i class="bi bi-plus-circle me-1"></i>Tambah Item
        </button>
        <a href="<?= base_url('budget/export/' . $event->event_id); ?>" class="btn btn-outline-primary">
            <i class="bi bi-download me-1"></i>Export
        </a>
    </div>
</div>

<!-- Approved Vendor Requests Info -->
<?php if (!empty($approved_requests)): ?>
<div class="card-glass p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i>Vendor yang Disetujui</h6>
        <a href="<?= base_url('budget/auto_generate_from_requests/' . $event->event_id); ?>" class="btn btn-success btn-sm">
            <i class="bi bi-magic me-1"></i>Auto-fill Semua
        </a>
    </div>
    <p class="text-muted mb-3">Vendor berikut telah menyetujui permintaan layanan Anda dan dapat ditambahkan ke budget secara otomatis:</p>
    
    <div class="row">
        <?php foreach ($approved_requests as $request): ?>
            <div class="col-md-6 mb-3">
                <div class="approved-request-card p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-1"><?= htmlspecialchars($request->vendor_name); ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($request->kategori_layanan); ?></small>
                        </div>
                        <span class="badge badge-success-custom">Disetujui</span>
                    </div>
                    <div class="mb-2">
                        <strong><?= htmlspecialchars($request->layanan_diminta); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-calendar me-1"></i><?= date('d M Y', strtotime($request->tanggal_acara)); ?>
                        </small>
                        <strong class="text-primary">Rp <?= number_format($request->budget_estimasi, 0, ',', '.'); ?></strong>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Budget Summary Cards -->
<?php if ($budget_summary): ?>
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div class="stat-info">
                <h4>Rp <?= number_format($budget_summary['total_anggaran'], 0, ',', '.'); ?></h4>
                <p>Total Anggaran</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card secondary">
            <div class="stat-icon">
                <i class="bi bi-credit-card"></i>
            </div>
            <div class="stat-info">
                <h4>Rp <?= number_format($budget_summary['total_terpakai'], 0, ',', '.'); ?></h4>
                <p>Sudah Terpakai</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: var(--primary-green-gradient);">
            <div class="stat-icon">
                <i class="bi bi-piggy-bank"></i>
            </div>
            <div class="stat-info">
                <h4>Rp <?= number_format($budget_summary['sisa_anggaran'], 0, ',', '.'); ?></h4>
                <p>Sisa Anggaran</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="stat-icon">
                <i class="bi bi-shop"></i>
            </div>
            <div class="stat-info">
                <h4>Rp <?= number_format($budget_summary['vendor_cost'], 0, ',', '.'); ?></h4>
                <p>Biaya Vendor</p>
            </div>
        </div>
    </div>
</div>

<!-- Progress Bar -->
<div class="card-glass p-4 mb-4">
    <h6 class="mb-3"><i class="bi bi-bar-chart me-2"></i>Progress Anggaran</h6>
    <?php 
    $percentage = $budget_summary['total_anggaran'] > 0 ? ($budget_summary['total_terpakai'] / $budget_summary['total_anggaran']) * 100 : 0;
    $progress_color = $percentage >= 90 ? 'bg-danger' : ($percentage >= 70 ? 'bg-warning' : 'bg-success');
    $percentage_str = number_format($percentage, 1);
    ?>
    <div class="d-flex justify-content-between mb-2">
        <span>Penggunaan Anggaran</span>
        <span><?= $percentage_str; ?>%</span>
    </div>
    <div class="progress" style="height: 12px;">
        <div class="progress-bar <?= $progress_color; ?>" style="width: <?= $percentage_str; ?>%;"></div>
    </div>
    
    <?php if ($percentage >= 90): ?>
        <div class="alert alert-warning mt-3 mb-0">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Peringatan:</strong> Anggaran hampir habis! Pertimbangkan untuk menambah anggaran atau mengurangi pengeluaran.
        </div>
    <?php elseif ($percentage >= 70): ?>
        <div class="alert alert-info mt-3 mb-0">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Info:</strong> Anggaran sudah terpakai lebih dari 70%. Pantau pengeluaran selanjutnya.
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Budget Items Table -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-ul me-2"></i>Detail Pengeluaran</h5>
    
    <?php if (empty($budget_items)): ?>
        <div class="text-center py-5">
            <i class="bi bi-receipt" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada item pengeluaran</p>
            <button class="btn btn-gradient mt-2" data-bs-toggle="modal" data-bs-target="#addBudgetModal">
                <i class="bi bi-plus-circle me-1"></i>Tambah Item Pertama
            </button>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Detail</th>
                        <?php if (!empty($budget_items) && isset($budget_items[0]->vendor_name)): ?>
                        <th>Vendor</th>
                        <?php endif; ?>
                        <th>Estimasi</th>
                        <th>Realisasi</th>
                        <th>Selisih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($budget_items as $item): ?>
                        <tr>
                            <td>
                                <span class="badge badge-gradient"><?= htmlspecialchars($item->kategori_pengeluaran); ?></span>
                            </td>
                            <td><?= htmlspecialchars($item->detail_pengeluaran); ?></td>
                            <?php if (isset($item->vendor_name)): ?>
                            <td>
                                <?php if (!empty($item->vendor_name)): ?>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-shop me-1 text-primary"></i>
                                        <span><?= htmlspecialchars($item->vendor_name); ?></span>
                                    </div>
                                    <small class="text-muted"><?= htmlspecialchars($item->vendor_kategori); ?></small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                            <td>Rp <?= number_format($item->estimasi_biaya, 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($item->realisasi_biaya, 0, ',', '.'); ?></td>
                            <td>
                                <?php 
                                $selisih = $item->realisasi_biaya - $item->estimasi_biaya;
                                $class = $selisih > 0 ? 'text-danger' : ($selisih < 0 ? 'text-success' : 'text-muted');
                                ?>
                                <span class="<?= $class; ?>">
                                    <?= $selisih > 0 ? '+' : ''; ?>Rp <?= number_format($selisih, 0, ',', '.'); ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" onclick="editBudgetItem(<?= $item->budget_id; ?>)" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= base_url('budget/delete_item/' . $item->budget_id); ?>" 
                                       class="btn btn-outline-danger" 
                                       onclick="return confirm('Hapus item ini?')" title="Hapus">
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

<!-- Add Budget Item Modal -->
<div class="modal fade" id="addBudgetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Item Pengeluaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?= form_open('budget/add_item'); ?>
                    <input type="hidden" name="event_id" value="<?= $event->event_id; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_pengeluaran" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Venue">Venue</option>
                            <option value="Dekorasi">Dekorasi</option>
                            <option value="Catering">Catering</option>
                            <option value="Dokumentasi">Dokumentasi</option>
                            <option value="Entertainment">Entertainment</option>
                            <option value="Sound System">Sound System</option>
                            <option value="Transport">Transport</option>
                            <option value="Akomodasi">Akomodasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Vendor</label>
                        <select name="vendor_id" class="form-select">
                            <option value="">-- Pilih Vendor (Opsional) --</option>
                            <?php if (!empty($available_vendors)): ?>
                                <?php foreach ($available_vendors as $vendor): ?>
                                    <option value="<?= $vendor->vendor_id; ?>">
                                        <?= htmlspecialchars($vendor->nama_usaha); ?> - <?= htmlspecialchars($vendor->kategori_layanan); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted">Pilih vendor yang bertanggung jawab untuk pengeluaran ini</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Detail Pengeluaran <span class="text-danger">*</span></label>
                        <input type="text" name="detail_pengeluaran" class="form-control" placeholder="Contoh: Sewa gedung ballroom" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estimasi Biaya <span class="text-danger">*</span></label>
                            <input type="number" name="estimasi_biaya" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Realisasi Biaya</label>
                            <input type="number" name="realisasi_biaya" class="form-control" placeholder="0">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gradient">
                            <i class="bi bi-plus-circle me-1"></i>Tambah
                        </button>
                    </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Budget Item Modal -->
<div class="modal fade" id="editBudgetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Item Pengeluaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?= form_open('budget/update_item', array('id' => 'editBudgetForm')); ?>
                    <input type="hidden" name="budget_id" id="edit_budget_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_pengeluaran" id="edit_kategori_pengeluaran" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Venue">Venue</option>
                            <option value="Dekorasi">Dekorasi</option>
                            <option value="Catering">Catering</option>
                            <option value="Dokumentasi">Dokumentasi</option>
                            <option value="Entertainment">Entertainment</option>
                            <option value="Sound System">Sound System</option>
                            <option value="Transport">Transport</option>
                            <option value="Akomodasi">Akomodasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Vendor</label>
                        <select name="vendor_id" id="edit_vendor_id" class="form-select">
                            <option value="">-- Pilih Vendor (Opsional) --</option>
                            <?php if (!empty($available_vendors)): ?>
                                <?php foreach ($available_vendors as $vendor): ?>
                                    <option value="<?= $vendor->vendor_id; ?>">
                                        <?= htmlspecialchars($vendor->nama_usaha); ?> - <?= htmlspecialchars($vendor->kategori_layanan); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted">Pilih vendor yang bertanggung jawab untuk pengeluaran ini</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Detail Pengeluaran <span class="text-danger">*</span></label>
                        <input type="text" name="detail_pengeluaran" id="edit_detail_pengeluaran" class="form-control" placeholder="Contoh: Sewa gedung ballroom" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estimasi Biaya <span class="text-danger">*</span></label>
                            <input type="number" name="estimasi_biaya" id="edit_estimasi_biaya" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Realisasi Biaya</label>
                            <input type="number" name="realisasi_biaya" id="edit_realisasi_biaya" class="form-control" placeholder="0">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gradient">
                            <i class="bi bi-check-circle me-1"></i>Update
                        </button>
                    </div>
                <?= form_close(); ?>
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
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-card.secondary {
    background: var(--secondary-gradient);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-info h4 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stat-info p {
    font-size: 0.875rem;
    opacity: 0.9;
    margin-bottom: 0;
}

.approved-request-card {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(40, 167, 69, 0.2);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.approved-request-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.15);
    border-color: rgba(40, 167, 69, 0.4);
}
</style>

<script>
function editBudgetItem(budgetId) {
    // Fetch budget item data
    fetch(BASE_URL + 'budget/get_item/' + budgetId)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Populate form with existing data
            document.getElementById('edit_budget_id').value = data.data.budget_id;
            document.getElementById('edit_kategori_pengeluaran').value = data.data.kategori_pengeluaran;
            document.getElementById('edit_vendor_id').value = data.data.vendor_id || '';
            document.getElementById('edit_detail_pengeluaran').value = data.data.detail_pengeluaran;
            document.getElementById('edit_estimasi_biaya').value = data.data.estimasi_biaya;
            document.getElementById('edit_realisasi_biaya').value = data.data.realisasi_biaya || '';
            
            // Update form action
            document.getElementById('editBudgetForm').action = BASE_URL + 'budget/update_item/' + budgetId;
            
            // Show modal
            new bootstrap.Modal(document.getElementById('editBudgetModal')).show();
        } else {
            showAlert('error', data.error || 'Gagal memuat data item budget');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan saat memuat data');
    });
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success-custom' : 'alert-danger-custom';
    const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
    
    const alertHtml = `<div class="alert alert-custom ${alertClass} alert-dismissible fade show" role="alert">
        <i class="bi ${icon} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    
    const container = document.querySelector('.page-header');
    container.insertAdjacentHTML('afterend', alertHtml);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Handle form submission
document.getElementById('editBudgetForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const budgetId = document.getElementById('edit_budget_id').value;
    
    fetch(BASE_URL + 'budget/update_item/' + budgetId, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            // Close modal and reload page
            bootstrap.Modal.getInstance(document.getElementById('editBudgetModal')).hide();
            location.reload();
        } else {
            showAlert('error', 'Gagal memperbarui item budget');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan saat memperbarui data');
    });
});
</script>