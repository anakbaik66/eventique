<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-briefcase me-2"></i>Tugas Saya sebagai Vendor
    </h1>
    <p class="page-subtitle lead-contrast">Lihat event yang mempekerjakan usaha Anda</p>
</div>

<div class="card-glass p-4 mb-4">
    <?php if (empty($events)): ?>
        <div class="text-center py-5 text-muted">Belum ada event yang menugaskan Anda.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Nama Event</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Peran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $e): ?>
                    <tr>
                        <td><?= htmlspecialchars($e->nama_event); ?></td>
                        <td><?= date('d M Y', strtotime($e->tanggal_event)); ?></td>
                        <td><?= htmlspecialchars($e->lokasi_event ?: '-'); ?></td>
                        <td><?= htmlspecialchars($e->peran_vendor ?: '-'); ?></td>
                        <td>
                            <a href="<?= base_url('event'); ?>" class="btn btn-sm btn-outline-custom">Lihat Event</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
