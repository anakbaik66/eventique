<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-shop me-2"></i>Manajemen Vendor
    </h1>
    <p class="page-subtitle lead-contrast">Pengelolaan data vendor lokal untuk kebutuhan event</p>
</div>

<!-- Form Vendor -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-plus-circle me-2"></i>Tambah Vendor Baru</h5>
    <?php $role = isset($user['peran']) ? $user['peran'] : ''; ?>
    <?php if ($role == 'vendor' || $role == 'admin'): ?>
    <?= form_open('vendor/create'); ?>
        <?php $role = isset($user['peran']) ? $user['peran'] : ''; ?>
        <?= form_open('vendor/create'); ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                    <input type="text" name="nama_usaha" class="form-control" placeholder="Nama vendor" required>
                </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Kategori Layanan</label>
                <select name="kategori_layanan" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Dekorasi">Dekorasi</option>
                    <option value="Catering">Catering</option>
                    <option value="Dokumentasi">Dokumentasi</option>
                    <option value="Entertainment">Entertainment</option>
                    <option value="Sound System">Sound System</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Minimal (Rp)</label>
                <input type="number" name="harga_minimal" class="form-control" placeholder="0">
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Kontak</label>
                <input type="text" name="kontak" class="form-control" placeholder="Nomor telepon">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" placeholder="Alamat vendor">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi singkat">
            </div>
        </div>
        <button type="submit" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i> Tambah Vendor
        </button>
    <?= form_close(); ?>
    <?php else: ?>
        <div class="text-muted">Anda tidak memiliki izin untuk menambah vendor di sini.</div>
        <div class="mt-3">
            <a href="<?= base_url('vendor/apply'); ?>" class="btn btn-primary-custom">Ajukan Jadi Vendor</a>
        </div>
    <?php endif; ?>
</div>

<?php if (isset($user['peran']) && $user['peran'] == 'vendor'): ?>
    <div class="card-glass p-4 mb-4">
        <h5 class="mb-3"><i class="bi bi-list-check me-2"></i>Tugas Saya</h5>
        <a href="<?= base_url('vendor/my_events'); ?>" class="btn btn-outline-custom">Lihat Tugas dan Penugasan</a>
    </div>
<?php endif; ?>

<!-- Tambah Vendor ke Event -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-link-45deg me-2"></i>Tambah Vendor ke Event</h5>
    <?php if ($role == 'user' || $role == 'admin'): ?>
    <?= form_open('vendor/add_to_event'); ?>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Pilih Event</label>
                <select name="event_id" class="form-select" required>
                    <option value="">-- Pilih Event --</option>
                    <?php foreach ($events as $event): ?>
                        <option value="<?= $event->event_id; ?>"><?= htmlspecialchars($event->nama_event); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Pilih Vendor</label>
                <select name="vendor_id" class="form-select" required>
                    <option value="">-- Pilih Vendor --</option>
                    <?php foreach ($vendors as $vendor): ?>
                        <option value="<?= $vendor->vendor_id; ?>"><?= htmlspecialchars($vendor->nama_usaha); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Peran Vendor</label>
                <select name="peran_vendor" class="form-select">
                    <option value="">-- Pilih Peran --</option>
                    <option value="Dekorasi">Dekorasi</option>
                    <option value="Catering">Catering</option>
                    <option value="Dokumentasi">Dokumentasi</option>
                    <option value="Entertainment">Entertainment</option>
                    <option value="Sound System">Sound System</option>
                </select>
            </div>
                <div class="col-md-3 mb-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-link me-1"></i> Tambah ke Event
                </button>
            </div>
        </div>
    <?= form_close(); ?>
    <?php else: ?>
        <div class="text-muted">Hanya pengguna dan admin yang dapat menautkan vendor ke event.</div>
    <?php endif; ?>
    
    <small class="text-muted">
        <i class="bi bi-info-circle me-1"></i>
        Checklist otomatis akan dibuat berdasarkan peran vendor yang dipilih (Dekorasi, Catering, atau Dokumentasi).
    </small>
</div>

<!-- Daftar Vendor -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-ul me-2"></i>Daftar Vendor</h5>

    <!-- Filter by kategori -->
    <form method="get" class="row g-2 mb-3">
        <div class="col-auto">
            <select name="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                <option value="Dekorasi" <?= isset($selected_kategori) && $selected_kategori=='Dekorasi' ? 'selected' : ''; ?>>Dekorasi</option>
                <option value="Catering" <?= isset($selected_kategori) && $selected_kategori=='Catering' ? 'selected' : ''; ?>>Catering</option>
                <option value="Dokumentasi" <?= isset($selected_kategori) && $selected_kategori=='Dokumentasi' ? 'selected' : ''; ?>>Dokumentasi</option>
                <option value="Entertainment" <?= isset($selected_kategori) && $selected_kategori=='Entertainment' ? 'selected' : ''; ?>>Entertainment</option>
                <option value="Sound System" <?= isset($selected_kategori) && $selected_kategori=='Sound System' ? 'selected' : ''; ?>>Sound System</option>
                <option value="Lainnya" <?= isset($selected_kategori) && $selected_kategori=='Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-custom">Filter</button>
        </div>
        <div class="col-auto">
            <a href="<?= base_url('vendor'); ?>" class="btn btn-outline-custom">Reset</a>
        </div>
        <?php if ($role == 'user'): ?>
        <div class="col-auto ms-auto">
            <a href="<?= base_url('vendor_request/my_requests'); ?>" class="btn btn-outline-primary">
                <i class="bi bi-send me-1"></i>Request Saya
            </a>
        </div>
        <?php endif; ?>
    </form>

    <?php if (empty($vendor_list)): ?>
        <div class="text-center py-5">
            <i class="bi bi-shop-window" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada vendor. Tambah vendor pertama!</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
                        <th>Kategori</th>
                        <th>Harga Minimal</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <?php if ($role == 'user'): ?>
                        <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vendor_list as $vendor): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($vendor->nama_usaha); ?></strong></td>
                            <td>
                                <?php if ($vendor->kategori_layanan): ?>
                                    <span class="badge badge-gradient"><?= htmlspecialchars($vendor->kategori_layanan); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>Rp <?= number_format($vendor->harga_minimal, 0, ',', '.'); ?></td>
                            <td><?= $vendor->kontak ?: '-'; ?></td>
                            <td><?= $vendor->alamat ?: '-'; ?></td>
                            <td>
                                <?php if (isset($vendor->status_verifikasi) && $vendor->status_verifikasi == 'terverifikasi'): ?>
                                    <span class="badge badge-success-custom">Terverifikasi</span>
                                <?php else: ?>
                                    <span class="badge badge-warning-custom">Pending</span>
                                <?php endif; ?>
                            </td>
                            <?php if ($role == 'user'): ?>
                            <td>
                                <?php if (isset($vendor->status_verifikasi) && $vendor->status_verifikasi == 'terverifikasi'): ?>
                                    <button class="btn btn-gradient btn-sm" onclick="requestVendor(<?= $vendor->vendor_id; ?>)">
                                        <i class="bi bi-send me-1"></i>Request
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">Belum terverifikasi</span>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Vendor Request Modal -->
<?php if ($role == 'user'): ?>
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Layanan Vendor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?= form_open('vendor_request/create'); ?>
                    <input type="hidden" name="vendor_id" id="requestVendorId">
                    
                    <div class="mb-3">
                        <label class="form-label">Vendor</label>
                        <input type="text" id="requestVendorName" class="form-control" readonly>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Layanan yang Diminta <span class="text-danger">*</span></label>
                            <input type="text" name="layanan_diminta" class="form-control" placeholder="Contoh: Dekorasi pernikahan" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Event (Opsional)</label>
                            <select name="event_id" class="form-select">
                                <option value="">-- Pilih Event --</option>
                                <?php foreach ($events as $event): ?>
                                    <option value="<?= $event->event_id; ?>"><?= htmlspecialchars($event->nama_event); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Budget Estimasi (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="budget_estimasi" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Acara <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_acara" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Kebutuhan <span class="text-danger">*</span></label>
                        <textarea name="deskripsi_kebutuhan" class="form-control" rows="4" placeholder="Jelaskan detail kebutuhan Anda..." required></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Catatan:</strong> Request akan dikirim ke vendor untuk disetujui. Jika disetujui, Anda dapat menghubungi vendor via WhatsApp.
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gradient">
                            <i class="bi bi-send me-1"></i>Kirim Request
                        </button>
                    </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>

<script>
function requestVendor(vendorId) {
    // Find vendor name from table
    const row = event.target.closest('tr');
    const vendorName = row.querySelector('td:first-child strong').textContent;
    
    document.getElementById('requestVendorId').value = vendorId;
    document.getElementById('requestVendorName').value = vendorName;
    
    new bootstrap.Modal(document.getElementById('requestModal')).show();
}

// Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.querySelector('input[name="tanggal_acara"]');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
    }
});
</script>
<?php endif; ?>
