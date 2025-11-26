<div class="d-flex flex-column" style="min-height:100%;">
<style>
    .stat-card {
        position: relative;
        min-height: 180px;
        color: var(--text-primary);
        transition: transform .25s ease;
    }
    .stat-card:hover {
        transform: translateY(-6px);
    }
    .stat-toggle {
        border: none;
        background: rgba(15,23,42,.08);
        color: var(--text-primary);
        border-radius: 999px;
        width: 48px;
        height: 48px;
        font-size: 1.25rem;
        display:flex;
        align-items:center;
        justify-content:center;
        cursor:pointer;
        box-shadow: 0 10px 20px rgba(15,23,42,.12);
    }
    body.theme-dark .stat-toggle {
        background: rgba(255,255,255,.1);
        box-shadow: 0 10px 25px rgba(0,0,0,.45);
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 600;
        letter-spacing: .05em;
    }
    .stat-value[data-hidden="true"] .value {
        filter: blur(5px);
    }
</style>
<div class="mb-4">
    <div class="row g-4">
<?php
    $stats = $data['stats'] ?? [];
    $totalDocs = $stats['total_documents'] ?? 0;
    $uploadedThisMonth = $stats['uploaded_this_month'] ?? 0;
    $privateDocs = $stats['private_documents'] ?? 0;
    $totalUsers = $stats['total_users'] ?? 0;
    $recentDocuments = $data['recent_documents'] ?? [];
?>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card content-box p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary" data-i18n="home_total_docs">Total Dokumen</span>
                    <button type="button" class="stat-toggle" data-target="stat-total-docs" aria-label="Toggle total dokumen">📄</button>
                </div>
                <div class="h3 m-0 stat-value" id="stat-total-docs" data-hidden="true" data-stat-value="<?php echo number_format($totalDocs); ?>">
                    <span class="value">••••</span>
                </div>
                <small class="text-secondary">Total dokumen tersimpan</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card content-box p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary" data-i18n="home_uploaded_this_month">Diupload Bulan Ini</span>
                    <button type="button" class="stat-toggle" data-target="stat-upload-month" aria-label="Toggle upload bulan ini">⤴️</button>
                </div>
                <div class="h3 m-0 stat-value" id="stat-upload-month" data-hidden="true" data-stat-value="<?php echo number_format($uploadedThisMonth); ?>">
                    <span class="value">••••</span>
                </div>
                <small class="text-secondary">Dokumen baru bulan berjalan</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card content-box p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary" data-i18n="home_secret_docs">Dok. Rahasia</span>
                    <button type="button" class="stat-toggle" data-target="stat-private-docs" aria-label="Toggle dokumen rahasia">🔒</button>
                </div>
                <div class="h3 m-0 stat-value" id="stat-private-docs" data-hidden="true" data-stat-value="<?php echo number_format($privateDocs); ?>">
                    <span class="value">••••</span>
                </div>
                <small class="text-secondary">Dokumen berstatus private</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card content-box p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary" data-i18n="home_total_users">Total Pengguna</span>
                    <button type="button" class="stat-toggle" data-target="stat-total-users" aria-label="Toggle total pengguna">👥</button>
                </div>
                <div class="h3 m-0 stat-value" id="stat-total-users" data-hidden="true" data-stat-value="<?php echo number_format($totalUsers); ?>">
                    <span class="value">••••</span>
                </div>
                <small class="text-secondary">Pengguna aktif saat ini</small>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mt-1 flex-grow-1 align-content-stretch">
        <div class="col-12 d-flex">
            <div class="content-box p-4 h-100 w-100 d-flex flex-column">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="m-0" data-i18n="home_recent">Aktivitas Terbaru</h6>
                    <a href="<?php echo APP_PATH; ?>/Log/index" class="small" data-i18n="home_view_all">Lihat semua</a>
                </div>
                <div class="list-group list-group-flush flex-grow-1 overflow-auto">
                <?php if (empty($recentDocuments)): ?>
                    <div class="list-group-item" style="background:transparent;">
                        <div class="text-secondary">Belum ada aktivitas terbaru.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($recentDocuments as $doc): ?>
                    <?php
                        $isPrivate = ($doc['visibility'] ?? 'public') === 'private';
                        $rawRole = (string) ($doc['role_name'] ?? '');
                        $roleLabel = $rawRole !== '' ? ucfirst(strtolower($rawRole)) : '';
                        $uploaderLabel = trim((string) ($doc['full_name'] ?? ''));
                        if ($uploaderLabel === '') {
                            $uploaderLabel = $roleLabel !== '' ? $roleLabel : 'Pengguna';
                        }
                    ?>
                    <div class="list-group-item" style="background:transparent;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-start gap-3">
                                <div class="fs-4">
                                    <?php echo $isPrivate ? '🔒' : '🔓'; ?>
                                </div>
                                <div>
                                    <div class="fw-semibold mb-1">
                                        <?php echo htmlspecialchars($uploaderLabel); ?>
                                        <span class="text-secondary fw-normal">mengunggah</span>
                                        <span class="badge bg-light text-dark"><?php echo htmlspecialchars($doc['title']); ?></span>
                                        <span class="badge <?php echo $isPrivate ? 'bg-warning text-dark' : 'bg-info text-dark'; ?>">
                                            <?php echo ucfirst($doc['visibility']); ?>
                                        </span>
                                    </div>
                                    <small class="text-secondary"><?php echo date('d M Y H:i', strtotime($doc['created_at'])); ?></small>
                                </div>
                            </div>
                            <a class="btn btn-sm btn-outline-secondary" href="<?php echo APP_PATH; ?>/Documents/view/<?php echo (int) $doc['id']; ?>">Lihat</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>
                </div>
            </div>
        <div class="col-12 d-flex">
            <div class="content-box p-4 h-100 w-100">
                <h6 class="mb-3" data-i18n="home_quick">Aksi Cepat</h6>
                <div class="d-flex gap-3 flex-wrap">
                    <a class="btn btn-primary flex-fill" href="<?php echo APP_PATH; ?>/Upload/index">⤴️ <span data-i18n="home_upload">Upload Dokumen</span></a>
                    <a class="btn btn-outline-secondary flex-fill" href="<?php echo APP_PATH; ?>/Documents/index">🗂️ <span data-i18n="home_manage_docs">Kelola Dokumen</span></a>
                    <a class="btn btn-outline-secondary flex-fill" href="<?php echo APP_PATH; ?>/Log/index">📜 <span data-i18n="home_activity_log">Log Aktivitas</span></a>
                </div>
            </div>
        </div>
    </div>
</div>
 </div>
<script>
(function(){
    var STORAGE_PREFIX = 'stat-visibility-';

    function updateStatDisplay(stat, hidden) {
        var displayValue = stat.getAttribute('data-stat-value') || '0';
        var valueEl = stat.querySelector('.value');
        if (!valueEl) {
            valueEl = document.createElement('span');
            valueEl.className = 'value';
            stat.appendChild(valueEl);
        }
        if (hidden) {
            stat.setAttribute('data-hidden', 'true');
            valueEl.textContent = '••••';
        } else {
            stat.setAttribute('data-hidden', 'false');
            valueEl.textContent = displayValue;
        }
    }

    document.querySelectorAll('.stat-value').forEach(function(stat){
        var id = stat.id;
        if (!id) return;
        var stored = localStorage.getItem(STORAGE_PREFIX + id);
        if (stored === 'visible') {
            updateStatDisplay(stat, false);
        } else if (stored === 'hidden') {
            updateStatDisplay(stat, true);
        } else {
            updateStatDisplay(stat, stat.getAttribute('data-hidden') === 'true');
        }
    });

    document.querySelectorAll('.stat-toggle').forEach(function(btn){
        btn.addEventListener('click', function(){
            var targetId = this.getAttribute('data-target');
            var stat = document.getElementById(targetId);
            if (!stat) return;
            var hidden = stat.getAttribute('data-hidden') === 'true';
            var nextHidden = !hidden;
            updateStatDisplay(stat, nextHidden);
            localStorage.setItem(STORAGE_PREFIX + targetId, nextHidden ? 'hidden' : 'visible');
        });
    });
})();
</script>
