<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-people me-2"></i>Kelola Customer
    </h1>
    <p class="page-subtitle">Pantau dan kelola customer di sistem</p>
</div>

<!-- Customers List -->
<div class="card-glass p-4">
    <?php if (empty($customers)): ?>
        <div class="text-center py-5">
            <i class="bi bi-people" style="font-size: 3rem; color: var(--text-secondary);"></i>
            <h5 class="mt-3 text-muted">Tidak ada customer</h5>
            <p class="text-muted">Belum ada customer yang terdaftar di sistem.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle me-3">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($customer->nama); ?></strong>
                                    <br><small class="text-muted">ID: <?= $customer->user_id; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <i class="bi bi-envelope me-1"></i>
                            <?= htmlspecialchars($customer->email); ?>
                        </td>
                        <td>
                            <i class="bi bi-calendar me-1"></i>
                            <?= date('d/m/Y', strtotime($customer->tanggal_daftar)); ?>
                        </td>
                        <td>
                            <span class="badge bg-primary">
                                <i class="bi bi-person-check me-1"></i>
                                Customer
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url('admin/customer_detail/' . $customer->user_id); ?>" 
                                   class="btn btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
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
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--secondary-gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-primary);
    font-size: 1.2rem;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: var(--text-primary);
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}
</style>