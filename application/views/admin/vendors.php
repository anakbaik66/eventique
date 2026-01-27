<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-shop me-2"></i>Kelola Vendor
    </h1>
    <p class="page-subtitle">Verifikasi dan kelola vendor di sistem</p>
</div>

<!-- Filter Tabs -->
<div class="card-glass p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <ul class="nav nav-pills mb-0">
            <li class="nav-item">
                <a class="nav-link <?= $status_filter == 'all' ? 'active' : ''; ?>" href="<?= base_url('admin/vendors?status=all'); ?>">
                    <i class="bi bi-list me-1"></i>Semua
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $status_filter == 'pending' ? 'active' : ''; ?>" href="<?= base_url('admin/vendors?status=pending'); ?>">
                    <i class="bi bi-clock-history me-1"></i>Menunggu Verifikasi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $status_filter == 'verified' ? 'active' : ''; ?>" href="<?= base_url('admin/vendors?status=verified'); ?>">
                    <i class="bi bi-check-circle me-1"></i>Terverifikasi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $status_filter == 'rejected' ? 'active' : ''; ?>" href="<?= base_url('admin/vendors?status=rejected'); ?>">
                    <i class="bi bi-x-circle me-1"></i>Ditolak
                </a>
            </li>
        </ul>
        
        <?php if (!empty($vendors)): ?>
        <div class="bulk-actions">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="bulkDelete()" id="bulkDeleteBtn" style="display: none;">
                <i class="bi bi-trash me-1"></i>Hapus Terpilih
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Vendors List -->
<div class="card-glass p-4">
    <?php if (empty($vendors)): ?>
        <div class="text-center py-5">
            <i class="bi bi-shop" style="font-size: 3rem; color: var(--text-secondary);"></i>
            <h5 class="mt-3 text-muted">Tidak ada vendor</h5>
            <p class="text-muted">Belum ada vendor dengan status yang dipilih.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="5%">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                        </th>
                        <th>Nama Usaha</th>
                        <th>Pemilik</th>
                        <th>Kategori</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vendors as $vendor): ?>
                    <tr>
                        <td>
                            <input type="checkbox" class="vendor-checkbox" value="<?= $vendor->vendor_id; ?>" onchange="updateBulkActions()">
                        </td>
                        <td>
                            <div>
                                <strong><?= htmlspecialchars($vendor->nama_usaha); ?></strong>
                                <?php if (!empty($vendor->alamat)): ?>
                                    <br><small class="text-muted">
                                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($vendor->alamat); ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div>
                                <strong><?= htmlspecialchars($vendor->nama_pemilik ?: 'N/A'); ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($vendor->email_pemilik ?: '-'); ?></small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary"><?= htmlspecialchars($vendor->kategori ?: 'Tidak ada'); ?></span>
                        </td>
                        <td>
                            <?php if (!empty($vendor->no_hp)): ?>
                                <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($vendor->no_hp); ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $status_class = '';
                            $status_icon = '';
                            switch ($vendor->status_verifikasi) {
                                case 'menunggu':
                                    $status_class = 'bg-warning';
                                    $status_icon = 'clock-history';
                                    $status_text = 'Menunggu';
                                    break;
                                case 'terverifikasi':
                                    $status_class = 'bg-success';
                                    $status_icon = 'check-circle';
                                    $status_text = 'Terverifikasi';
                                    break;
                                case 'ditolak':
                                    $status_class = 'bg-danger';
                                    $status_icon = 'x-circle';
                                    $status_text = 'Ditolak';
                                    break;
                                default:
                                    $status_class = 'bg-secondary';
                                    $status_icon = 'question-circle';
                                    $status_text = ucfirst($vendor->status_verifikasi ?: 'Pending');
                                    break;
                            }
                            ?>
                            <span class="badge <?= $status_class; ?>">
                                <i class="bi bi-<?= $status_icon; ?> me-1"></i>
                                <?= $status_text; ?>
                            </span>
                            <?php if (isset($vendor->status) && $vendor->status == 'tidak_aktif'): ?>
                                <br><span class="badge bg-dark mt-1" style="font-size: 0.7rem;">Non-Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url('admin/vendor_detail/' . $vendor->vendor_id); ?>" 
                                   class="btn btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                
                                <?php if ($vendor->status_verifikasi == 'menunggu'): ?>
                                    <a href="<?= base_url('admin/approve_vendor/' . $vendor->vendor_id); ?>" 
                                       class="btn btn-outline-success" title="Setujui"
                                       onclick="return confirm('Setujui vendor ini?')">
                                        <i class="bi bi-check"></i>
                                    </a>
                                    <a href="<?= base_url('admin/reject_vendor/' . $vendor->vendor_id); ?>" 
                                       class="btn btn-outline-danger" title="Tolak"
                                       onclick="return confirm('Tolak vendor ini?')">
                                        <i class="bi bi-x"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <!-- Delete button for all vendors -->
                                <a href="<?= base_url('admin/delete_vendor/' . $vendor->vendor_id); ?>" 
                                   class="btn btn-outline-danger" title="Hapus Vendor"
                                   onclick="return confirm('PERINGATAN: Menghapus vendor akan menghapus semua data terkait termasuk review. Vendor yang memiliki event aktif tidak dapat dihapus. Yakin ingin melanjutkan?')">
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

<style>
.nav-pills .nav-link {
    border-radius: 8px;
    margin-right: 0.5rem;
}

.nav-pills .nav-link.active {
    background: var(--primary-gradient);
}

.table th {
    border-top: none;
    font-weight: 600;
    color: var(--text-primary);
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}

.bulk-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
</style>

<script>
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.vendor-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.vendor-checkbox:checked');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    
    if (checkboxes.length > 0) {
        bulkDeleteBtn.style.display = 'inline-block';
        bulkDeleteBtn.textContent = `Hapus ${checkboxes.length} Vendor`;
    } else {
        bulkDeleteBtn.style.display = 'none';
    }
}

function bulkDelete() {
    const checkboxes = document.querySelectorAll('.vendor-checkbox:checked');
    const vendorIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (vendorIds.length === 0) {
        alert('Pilih vendor yang ingin dihapus');
        return;
    }
    
    const confirmMessage = `PERINGATAN: Anda akan menghapus ${vendorIds.length} vendor sekaligus. Ini akan menghapus semua data terkait termasuk review. Vendor yang memiliki event aktif tidak dapat dihapus. Yakin ingin melanjutkan?`;
    
    if (confirm(confirmMessage)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = BASE_URL + 'admin/bulk_delete_vendors';
        
        vendorIds.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'vendor_ids[]';
            input.value = id;
            form.appendChild(input);
        });
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>