<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-wallet2 me-2"></i>Ringkasan Anggaran
    </h1>
    <p class="page-subtitle">Kelola dan pantau anggaran untuk semua event Anda</p>
</div>

<!-- Overall Budget Summary -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div class="stat-info">
                <h4>Rp <?= number_format($total_all_budgets, 0, ',', '.'); ?></h4>
                <p>Total Anggaran</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card secondary">
            <div class="stat-icon">
                <i class="bi bi-credit-card"></i>
            </div>
            <div class="stat-info">
                <h4>Rp <?= number_format($total_all_spent, 0, ',', '.'); ?></h4>
                <p>Total Terpakai</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card" style="background: var(--primary-green-gradient);">
            <div class="stat-icon">
                <i class="bi bi-piggy-bank"></i>
            </div>
            <div class="stat-info">
                <h4>Rp <?= number_format($total_remaining, 0, ',', '.'); ?></h4>
                <p>Sisa Anggaran</p>
            </div>
        </div>
    </div>
</div>

<!-- Overall Progress -->
<?php if ($total_all_budgets > 0): ?>
<div class="card-glass p-4 mb-4">
    <h6 class="mb-3"><i class="bi bi-bar-chart me-2"></i>Progress Keseluruhan</h6>
    <?php 
    $overall_percentage = ($total_all_spent / $total_all_budgets) * 100;
    $progress_color = $overall_percentage >= 90 ? 'bg-danger' : ($overall_percentage >= 70 ? 'bg-warning' : 'bg-success');
    ?>
    <div class="d-flex justify-content-between mb-2">
        <span>Penggunaan Anggaran</span>
        <span><?= number_format($overall_percentage, 1); ?>%</span>
    </div>
    <div class="progress" style="height: 12px;">
        <div class="progress-bar <?= $progress_color; ?>" style="width: <?= $overall_percentage; ?>%"></div>
    </div>
</div>
<?php endif; ?>

<!-- Events Budget Breakdown -->
<div class="card-glass p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="bi bi-list-ul me-2"></i>Anggaran per Event</h5>
        <a href="<?= base_url('event'); ?>" class="btn btn-outline-primary">
            <i class="bi bi-plus-circle me-1"></i>Buat Event Baru
        </a>
    </div>
    
    <?php if (empty($events)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x" style="font-size: 4rem; opacity: 0.3;"></i>
            <p class="mt-3 text-muted">Belum ada event dengan anggaran</p>
            <a href="<?= base_url('event'); ?>" class="btn btn-gradient mt-2">
                <i class="bi bi-plus-circle me-1"></i>Buat Event Pertama
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($events as $event): ?>
                <?php 
                $summary = isset($budget_summaries[$event->event_id]) ? $budget_summaries[$event->event_id] : null;
                $percentage = 0;
                if ($summary && $summary['total_anggaran'] > 0) {
                    $percentage = ($summary['total_terpakai'] / $summary['total_anggaran']) * 100;
                }
                ?>
                <div class="col-md-6 mb-4">
                    <div class="budget-event-card p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="mb-1"><?= htmlspecialchars($event->nama_event); ?></h6>
                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($event->tanggal_event)); ?>
                                </small>
                            </div>
                            <?php 
                            $status_class = array(
                                'draft' => 'badge-warning-custom',
                                'aktif' => 'badge-gradient',
                                'selesai' => 'badge-success-custom'
                            );
                            $class = isset($status_class[$event->status_event]) ? $status_class[$event->status_event] : 'badge-gradient';
                            ?>
                            <span class="badge <?= $class; ?>"><?= ucfirst($event->status_event); ?></span>
                        </div>
                        
                        <?php if ($summary): ?>
                            <div class="budget-summary mb-3">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="budget-metric">
                                            <h6>Rp <?= number_format($summary['total_anggaran'], 0, ',', '.'); ?></h6>
                                            <small class="text-muted">Total</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="budget-metric">
                                            <h6>Rp <?= number_format($summary['total_terpakai'], 0, ',', '.'); ?></h6>
                                            <small class="text-muted">Terpakai</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="budget-metric">
                                            <h6>Rp <?= number_format($summary['sisa_anggaran'], 0, ',', '.'); ?></h6>
                                            <small class="text-muted">Sisa</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="budget-progress mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small>Progress</small>
                                    <small><?= number_format($percentage, 1); ?>%</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <?php 
                                    $progress_color = $percentage >= 90 ? 'bg-danger' : ($percentage >= 70 ? 'bg-warning' : 'bg-success');
                                    ?>
                                    <div class="progress-bar <?= $progress_color; ?>" style="width: <?= $percentage; ?>%"></div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <i class="bi bi-wallet" style="font-size: 2rem; opacity: 0.3;"></i>
                                <p class="text-muted mb-0">Belum ada anggaran</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="budget-actions">
                            <div class="btn-group w-100">
                                <a href="<?= base_url('budget/detail/' . $event->event_id); ?>" class="btn btn-gradient btn-sm">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                                <a href="<?= base_url('event/edit/' . $event->event_id); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil me-1"></i>Edit Event
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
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

.budget-event-card {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.budget-event-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.budget-metric h6 {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: var(--text-primary);
}

.budget-metric small {
    font-size: 0.75rem;
}

.budget-summary {
    background: rgba(0, 0, 0, 0.02);
    padding: 1rem;
    border-radius: 8px;
}

.budget-progress {
    background: rgba(0, 0, 0, 0.02);
    padding: 0.75rem;
    border-radius: 8px;
}
</style>