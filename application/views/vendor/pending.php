<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-hourglass-split me-2"></i>Permohonan Vendor
    </h1>
    <p class="page-subtitle lead-contrast">Daftar permohonan vendor yang menunggu verifikasi</p>
</div>

<div class="card-glass p-4 mb-4">
    <?php if (empty($pending)): ?>
        <div class="text-center py-5 text-muted">Tidak ada permohonan baru.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
                        <th>Kategori</th>
                        <th>Pengaju (user_id)</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p->nama_usaha); ?></td>
                        <td><?= htmlspecialchars($p->kategori_layanan ?: '-'); ?></td>
                        <td><?= htmlspecialchars($p->user_id ?: '-'); ?></td>
                        <td><?= htmlspecialchars($p->kontak ?: '-'); ?></td>
                            <td>
                            <a href="<?= base_url('vendor/approve/' . $p->vendor_id); ?>" class="btn btn-sm btn-primary-custom me-1" onclick="return confirm('Setujui vendor ini?')">Setujui</a>
                            <a href="<?= base_url('vendor/reject/' . $p->vendor_id); ?>" class="btn btn-sm btn-outline-custom text-danger" onclick="return confirm('Tolak vendor ini?')">Tolak</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
