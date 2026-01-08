<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-check2-square me-2"></i>Checklist Event
    </h1>
    <p class="page-subtitle">Monitoring progres persiapan event</p>
</div>

<!-- Pilih Event -->
<div class="card-glass p-4 mb-4">
    <h5 class="mb-4"><i class="bi bi-calendar-event me-2"></i>Pilih Event</h5>
    
    <div class="row">
        <div class="col-md-6">
                <select id="eventSelect" class="form-select" onchange="loadChecklist()">
                <option value="">-- Pilih Event --</option>
                <?php foreach ($events as $event): ?>
                    <option value="<?= $event->event_id; ?>"><?= htmlspecialchars($event->nama_event); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    
    <!-- Progress Bar -->
    <div id="progressSection" class="mt-4" style="display: none;">
        <div class="progress-header mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>Progress Event
                </h6>
                <span id="progressText" class="badge bg-primary">0%</span>
            </div>
        </div>
        <div class="progress-container">
            <div class="progress" style="height: 12px; background: rgba(0, 0, 0, 0.1); border-radius: 10px;">
                <div id="progressBar" class="progress-bar progress-bar-animated" 
                     style="background: var(--primary-green-gradient); border-radius: 10px; transition: width 0.6s ease;" 
                     role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="progress-labels mt-2">
                <small class="text-muted">
                    <span id="completedTasks">0</span> dari <span id="totalTasks">0</span> tugas selesai
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Tambah Checklist Manual -->
<?php $role = isset($user['peran']) ? $user['peran'] : ''; ?>
<!-- Tambah Checklist Manual -->
<?php if ($role == 'user' || $role == 'admin'): ?>
<div class="card-glass p-4 mb-4" id="addChecklistSection" style="display: none;">
    <h5 class="mb-4"><i class="bi bi-plus-circle me-2"></i>Tambah Checklist Manual</h5>
    
    <?= form_open('checklist/create'); ?>
        <input type="hidden" name="event_id" id="checklistEventId">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Deskripsi Tugas</label>
                <input type="text" name="deskripsi_tugas" class="form-control" placeholder="Masukkan tugas" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Deadline (Opsional)</label>
                <input type="date" name="deadline" class="form-control">
            </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-plus-lg me-1"></i> Tambah
                </button>
            </div>
        </div>
    <?= form_close(); ?>
</div>
<?php else: ?>
    <div class="card-glass p-4 mb-4" id="addChecklistSection" style="display: none;">
        <div class="text-muted">Anda tidak memiliki izin untuk menambah checklist.</div>
    </div>
<?php endif; ?>

<!-- Tabel Checklist -->
<div class="card-glass p-4">
    <h5 class="mb-4"><i class="bi bi-list-check me-2"></i>Daftar Checklist</h5>
    
    <div id="checklistEmpty" class="text-center py-5">
        <i class="bi bi-clipboard-x" style="font-size: 4rem; opacity: 0.3;"></i>
        <p class="mt-3 text-muted">Pilih event untuk melihat checklist</p>
    </div>
    
    <div id="checklistContent" style="display: none;">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Deskripsi Tugas</th>
                        <th width="15%">Deadline</th>
                        <th width="15%">Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="checklistTable"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentEventId = null;

function loadChecklist() {
    const eventId = document.getElementById('eventSelect').value;
    currentEventId = eventId;
    
    if (!eventId) {
        document.getElementById('checklistEmpty').style.display = 'block';
        document.getElementById('checklistContent').style.display = 'none';
        document.getElementById('progressSection').style.display = 'none';
        document.getElementById('addChecklistSection').style.display = 'none';
        return;
    }
    
    document.getElementById('checklistEventId').value = eventId;
    document.getElementById('addChecklistSection').style.display = 'block';
    
    fetch(BASE_URL + 'checklist/get_by_event/' + eventId)
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('checklistTable');
            tbody.innerHTML = '';
            
            if (data && data.length > 0) {
                let done = 0;
                data.forEach((item, index) => {
                    if (item.status === 'selesai') done++;
                    
                    const statusBadge = item.status === 'selesai' 
                        ? '<span class="badge badge-success-custom">Selesai</span>'
                        : '<span class="badge badge-warning-custom">Belum</span>';
                    
                                        const actionBtn = item.status === 'belum'
                                                ? `<a href="${BASE_URL}checklist/mark_done/${item.checklist_id}" class="btn btn-sm btn-primary-custom" onclick="return confirm('Tandai selesai?')">
                                                         <i class="bi bi-check-lg"></i> Selesai
                                                     </a>`
                                                : '<span class="text-muted">-</span>';
                    
                    tbody.innerHTML += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>
                                ${item.status === 'selesai' ? '<s class="text-muted">' : ''}
                                ${item.deskripsi_tugas}
                                ${item.status === 'selesai' ? '</s>' : ''}
                            </td>
                            <td>${item.deadline || '-'}</td>
                            <td>${statusBadge}</td>
                            <td>${actionBtn}</td>
                        </tr>
                    `;
                });
                
                // Update progress
                const percentage = Math.round((done / data.length) * 100);
                document.getElementById('progressText').innerText = `${percentage}%`;
                document.getElementById('progressBar').style.width = percentage + '%';
                document.getElementById('progressBar').setAttribute('aria-valuenow', percentage);
                document.getElementById('completedTasks').innerText = done;
                document.getElementById('totalTasks').innerText = data.length;
                document.getElementById('progressSection').style.display = 'block';
                
                // Add progress bar color based on percentage
                const progressBar = document.getElementById('progressBar');
                if (percentage === 100) {
                    progressBar.style.background = 'var(--primary-green-gradient)';
                    progressBar.classList.add('progress-bar-success');
                } else if (percentage >= 75) {
                    progressBar.style.background = 'linear-gradient(135deg, #38ef7d 0%, #11998e 100%)';
                } else if (percentage >= 50) {
                    progressBar.style.background = 'linear-gradient(135deg, #ffc107 0%, #ff8fab 100%)';
                } else {
                    progressBar.style.background = 'var(--primary-gradient)';
                }
                
                document.getElementById('checklistEmpty').style.display = 'none';
                document.getElementById('checklistContent').style.display = 'block';
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Belum ada checklist untuk event ini</td></tr>';
                document.getElementById('checklistEmpty').style.display = 'none';
                document.getElementById('checklistContent').style.display = 'block';
                document.getElementById('progressSection').style.display = 'none';
            }
        });
}
</script>
