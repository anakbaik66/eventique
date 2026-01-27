<?php $role = isset($user['peran']) ? $user['peran'] : ''; ?>

<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-shop me-2"></i>Vendor
    </h1>
    <p class="page-subtitle lead-contrast">Daftar vendor rujukan untuk keperluan perencanaan event Anda</p>
</div>

<!-- Info Vendor -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-info-circle me-2"></i>Informasi Layanan Vendor</h5>
    <p class="text-muted">Gunakan daftar ini sebagai referensi vendor pendukung untuk perencanaan event Anda. Hubungi vendor secara pribadi jika diperlukan informasi lebih lanjut.</p>
    <?php if ($role == 'user'): ?>
        <div class="mt-3">
            <a href="<?= base_url('vendor/apply'); ?>" class="btn btn-primary-custom">Ingin Bergabung Sebagai Vendor?</a>
        </div>
    <?php endif; ?>
</div>

<?php if ($role == 'vendor'): ?>
    <div class="card-glass p-4 mb-4">
        <h5 class="mb-3"><i class="bi bi-person-badge me-2"></i>Dashboard Saya</h5>
        <p class="text-muted">Kelola profil usaha dan lihat tugas event Anda di dashboard khusus vendor.</p>
        <a href="<?= base_url('vendor_dashboard'); ?>" class="btn btn-outline-custom">Buka Dashboard Vendor</a>
    </div>
<?php endif; ?>

<?php if ($role == 'user' || $role == 'admin'): ?>
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-link-45deg me-2"></i>Tambah Vendor ke Event</h5>
    
    <?= form_open('vendor/add_to_event'); ?>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Pilih Event</label>
                <select name="event_id" class="form-select" required>
                    <option value="">-- Pilih Event --</option>
                    <?php if (!empty($events)): ?>
                        <?php foreach ($events as $event): ?>
                            <option value="<?= $event->event_id; ?>"><?= htmlspecialchars($event->nama_event); ?> (<?= date('d/m/Y', strtotime($event->tanggal_event)); ?>)</option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Pilih Vendor</label>
                <select name="vendor_id" class="form-select" required>
                    <option value="">-- Pilih Vendor --</option>
                    <?php if (!empty($vendors)): ?>
                        <?php foreach ($vendors as $v): ?>
                            <option value="<?= $v->vendor_id; ?>"><?= htmlspecialchars($v->nama_usaha); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Peran Vendor</label>
                <select name="peran_vendor" class="form-select">
                    <option value="">-- Pilih Peran --</option>
                    <option value="Dekorasi">Dekorasi</option>
                    <option value="Fotografi">Fotografi</option>
                    <option value="MC acara kecil">MC acara kecil</option>
                    <option value="Catering ringan">Catering ringan</option>
                </select>
            </div>
                <div class="col-md-3 mb-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-link me-1"></i> Tambah ke Event
                </button>
            </div>
        </div>
    <?= form_close(); ?>
    
    <small class="text-muted">
        <i class="bi bi-info-circle me-1"></i> 
        Pilih event yang sudah ada untuk menambahkan vendor.
    </small>
</div>

<!-- Vendor yang Sudah Ditambahkan ke Event -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-calendar-check me-2"></i>Vendor dalam Perencanaan Event</h5>
    
    <?php 
    // Get assigned vendors for current user's events
    $this->db->select('ev.event_vendor_id, ev.peran_vendor, v.nama_usaha, v.kategori, v.no_hp, e.nama_event, e.tanggal_event');
    $this->db->from('event_vendor ev');
    $this->db->join('vendor v', 'ev.vendor_id = v.vendor_id');
    $this->db->join('event e', 'ev.event_id = e.event_id');
    $this->db->where('e.user_id', get_user_id());
    $this->db->order_by('e.tanggal_event', 'DESC');
    $assigned_vendors = $this->db->get()->result();
    ?>
    
    <?php if (empty($assigned_vendors)): ?>
        <div class="text-center py-4">
            <i class="bi bi-calendar-x" style="font-size: 3rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada vendor yang ditambahkan ke event Anda.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Vendor</th>
                        <th>Peran</th>
                        <th>Harga</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assigned_vendors as $av): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($av->nama_event); ?></strong><br>
                                <small class="text-muted"><?= date('d M Y', strtotime($av->tanggal_event)); ?></small>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($av->nama_usaha); ?></strong><br>
                                <span class="badge badge-gradient"><?= htmlspecialchars($av->kategori); ?></span>
                            </td>
                            <td><?= htmlspecialchars($av->peran_vendor ?: '-'); ?></td>
                            <td>
                                <span class="text-muted">Hubungi vendor untuk info harga</span>
                            </td>
                            <td>
                                <?php if (!empty($av->no_hp)): ?>
                                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $av->no_hp); ?>" target="_blank" class="btn btn-success btn-sm">
                                        <i class="bi bi-whatsapp me-1"></i><?= htmlspecialchars($av->no_hp); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('vendor/remove_from_event/' . $av->event_vendor_id); ?>" 
                                   class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('Hapus vendor ini dari event?')">
                                    <i class="bi bi-unlink me-1"></i>Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="alert alert-info mt-3">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Catatan:</strong> Vendor yang ditambahkan akan membantu dalam perencanaan event Anda. 
            Hubungi vendor secara langsung untuk negosiasi harga dan detail layanan.
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Daftar Vendor -->
<div class="card-glass p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="bi bi-list-ul me-2"></i>Daftar Vendor</h5>
        <form method="get" class="d-flex gap-2">
            <select name="kategori" class="form-select form-select-sm" style="width: auto;">
                <option value="">-- Semua Kategori --</option>
                <option value="Dekorasi" <?= isset($selected_kategori) && $selected_kategori=='Dekorasi' ? 'selected' : ''; ?>>Dekorasi</option>
                <option value="Fotografi" <?= isset($selected_kategori) && $selected_kategori=='Fotografi' ? 'selected' : ''; ?>>Fotografi</option>
                <option value="MC" <?= isset($selected_kategori) && $selected_kategori=='MC' ? 'selected' : ''; ?>>MC acara kecil</option>
                <option value="Catering" <?= isset($selected_kategori) && $selected_kategori=='Catering' ? 'selected' : ''; ?>>Catering ringan</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-custom">Filter</button>
        </form>
    </div>

    <?php if (empty($vendor_list)): ?>
        <div class="text-center py-5">
            <i class="bi bi-shop-window" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada vendor tersedia.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
                        <th>Kategori</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vendor_list as $vendor): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($vendor->nama_usaha); ?></strong></td>
                            <td>
                                <?php if (!empty($vendor->kategori)): ?>
                                    <span class="badge badge-gradient"><?= htmlspecialchars($vendor->kategori); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($vendor->alamat ?: '-'); ?></td>
                            <td>
                                <?php if (isset($vendor->status_verifikasi) && $vendor->status_verifikasi == 'terverifikasi'): ?>
                                    <span class="badge badge-success-custom">Terverifikasi</span>
                                <?php else: ?>
                                    <span class="badge badge-warning-custom">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-outline-info btn-sm" onclick="viewVendorDetail(<?= $vendor->vendor_id; ?>)">
                                        <i class="bi bi-info-circle me-1"></i>Detail
                                    </button>
                                    <?php if (in_array($vendor->vendor_id, $chosen_vendor_ids)): ?>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $vendor->no_hp); ?>" target="_blank" class="btn btn-success btn-sm" title="Chat WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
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

<!-- Vendor Detail Modal -->
<div class="modal fade" id="vendorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Profil Vendor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="vendorModalBody">
                <!-- Loaded via JS -->
            </div>
        </div>
    </div>
</div>

<script>
function viewVendorDetail(vendorId) {
    const vendors = <?= json_encode($vendor_list); ?>;
    const v = vendors.find(item => item.vendor_id == vendorId);
    
    if (v) {
        const body = `
            <div class="text-center mb-4">
                <h4 class="mb-1">${v.nama_usaha}</h4>
                <span class="badge badge-gradient">${v.kategori || 'Vendor'}</span>
            </div>
            <div class="info-list">
                <p><strong>Deskripsi:</strong><br>${v.deskripsi || '-'}</p>
                <p><strong>Alamat:</strong><br>${v.alamat || '-'}</p>
                <div class="alert alert-info mt-3 p-2 small">
                    <i class="bi bi-info-circle me-1"></i> Kontak WhatsApp akan muncul di tabel utama setelah vendor ini ditambahkan ke salah satu perencanaan event Anda.
                </div>
            </div>
        `;
        document.getElementById('vendorModalBody').innerHTML = body;
        new bootstrap.Modal(document.getElementById('vendorModal')).show();
    }
}
</script>
