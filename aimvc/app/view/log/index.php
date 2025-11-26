<style>
    :root {
        --log-accent: var(--primary, #2563eb);
        --log-muted: var(--text-secondary, #94a3b8);
        --log-card-bg: var(--content-box-bg);
        --log-card-border: var(--content-box-border);
        --log-body-bg: color-mix(in srgb, var(--content-box-bg) 80%, transparent);
        --log-private-bg: rgba(251,191,36,.18);
        --log-private-text: #b45309;
    }
    body.theme-dark {
        --log-muted: rgba(226,232,240,.8);
        --log-body-bg: color-mix(in srgb, var(--content-box-bg) 65%, transparent);
    }
    .log-card {
        border-radius: 32px;
        border: 1px solid var(--log-card-border);
        position: relative;
        overflow: hidden;
    }
    .log-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, var(--content-box-overlay), transparent 55%);
        pointer-events: none;
    }
    .log-header {
        position: relative;
        z-index: 1;
    }
    .log-header h5 { margin-bottom: .25rem; }
    .log-header small { color: var(--text-secondary); }

    .log-content {
        position: relative;
        padding: 2rem;
    }
    .log-content::before {
        content: '';
        position: absolute;
        top: 1rem;
        bottom: 1rem;
        left: 40px;
        width: 2px;
        background: linear-gradient(180deg, rgba(148,163,184,.35), rgba(148,163,184,.05));
    }

    .log-list {
        list-style: none;
        margin: 0;
        padding: 0;
        position: relative;
        z-index: 1;
    }
    .log-item {
        display: flex;
        gap: 1.5rem;
        padding-left: 2.75rem;
        padding-bottom: 2rem;
    }
    .log-item:last-child { padding-bottom: 0; }

    .log-node {
        position: relative;
        width: 56px;
        height: 56px;
        border-radius: 20px;
        background: color-mix(in srgb, var(--log-accent) 20%, transparent);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--log-accent);
        font-size: 1.5rem;
        box-shadow: 0 12px 25px color-mix(in srgb, var(--log-accent) 25%, transparent);
    }
    .log-node.private {
        background: var(--log-private-bg);
        color: var(--log-private-text);
        box-shadow: 0 12px 25px color-mix(in srgb, var(--log-private-bg) 55%, transparent);
    }
    .log-body {
        flex: 1;
        padding: 1.25rem 1.5rem;
        border-radius: 24px;
        border: 1px solid color-mix(in srgb, var(--log-card-border) 65%, transparent);
        background: var(--log-body-bg);
        backdrop-filter: blur(6px);
    }
    .log-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: .35rem;
    }
    .log-title span {
        color: var(--log-muted);
        font-weight: 400;
    }
    .log-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        font-size: .85rem;
        color: var(--log-muted);
    }
    .log-meta span { display: inline-flex; align-items: center; gap: .35rem; }

    .log-visibility {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .35rem .9rem;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 600;
        background: color-mix(in srgb, var(--log-accent) 15%, transparent);
        color: var(--log-accent);
    }
    .log-visibility.private {
        background: var(--log-private-bg);
        color: var(--log-private-text);
    }

    .log-footer {
        margin-top: .9rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        font-size: .85rem;
        color: var(--text-secondary);
    }
    .log-tags {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        flex-wrap: wrap;
    }
    .log-tag {
        padding: .35rem .75rem;
        border-radius: 12px;
        background: rgba(15,23,42,.08);
        font-size: .78rem;
        color: var(--text-primary);
    }
    body.theme-dark .log-tag {
        background: rgba(255,255,255,.08);
        color: rgba(255,255,255,.9);
    }

    @media (max-width: 992px) {
        .log-item {
            flex-direction: column;
            padding-left: 1.8rem;
        }
        .log-content::before { left: 28px; }
        .log-body { padding: 1.1rem 1.25rem; }
    }

    @media (max-width: 768px) {
        .log-content { padding: 1.4rem 1rem 1.4rem 1.25rem; }
        .log-content::before { left: 22px; }
        .log-item { padding-left: 1.25rem; gap: 1rem; }
        .log-node { width: 48px; height: 48px; border-radius: 16px; font-size: 1.2rem; }
        .log-footer { flex-direction: column; align-items: flex-start; }
    }
</style>
<div class="mb-4">
        <div class="log-card content-box">
        <div class="p-3 p-md-4 border-bottom log-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="m-0">Upload Log</h5>
                <small>Riwayat unggahan dokumen terbaru</small>
            </div>
            <a href="<?php echo APP_PATH; ?>/Upload/index" class="btn btn-primary">⤴️ Upload Dokumen</a>
        </div>
        <div class="log-content">
            <?php $logs = $data['logs'] ?? []; ?>
            <?php if (empty($logs)): ?>
                <div class="text-center text-secondary py-4">Belum ada aktivitas upload.</div>
            <?php else: ?>
                <ul class="log-list">
                    <?php foreach ($logs as $log): ?>
                    <?php
                        $isPrivate = ($log['visibility'] ?? 'public') === 'private';
                        $rawRole = (string) ($log['role_name'] ?? '');
                        $roleLabel = $rawRole !== '' ? ucfirst(strtolower($rawRole)) : '';
                        $uploaderLabel = trim((string) ($log['full_name'] ?? ''));
                        if ($uploaderLabel === '') {
                            $uploaderLabel = $roleLabel !== '' ? $roleLabel : 'Pengguna';
                        }
                    ?>
                    <li class="log-item">
                        <div class="log-node <?php echo $isPrivate ? 'private' : ''; ?>" title="<?php echo $isPrivate ? 'Private' : 'Public'; ?>">
                            <?php echo $isPrivate ? '🔒' : '📄'; ?>
                        </div>
                        <div class="log-body">
                            <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                                <div>
                                    <div class="log-title">
                                        <?php echo htmlspecialchars($uploaderLabel); ?>
                                        <span>mengunggah</span>
                                        “<?php echo htmlspecialchars($log['title']); ?>”
                                    </div>
                                    <div class="log-meta">
                                        <span>🕒 <?php echo date('d M Y H:i', strtotime($log['created_at'])); ?></span>
                                        <span>📁 <?php echo htmlspecialchars($log['file_name']); ?></span>
                                    </div>
                                </div>
                                <span class="log-visibility <?php echo $isPrivate ? 'private' : ''; ?>">
                                    <?php echo $isPrivate ? 'Private' : 'Public'; ?>
                                </span>
                            </div>
                            <div class="log-footer">
                                <div class="log-tags">
                                    <span class="log-tag">#Upload</span>
                                    <?php if ($isPrivate): ?>
                                        <span class="log-tag">#Internal</span>
                                    <?php else: ?>
                                        <span class="log-tag">#Terbuka</span>
                                    <?php endif; ?>
                                </div>
                                <span>Monitoring aktivitas dokumen</span>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
