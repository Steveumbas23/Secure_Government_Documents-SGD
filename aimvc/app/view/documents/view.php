<?php
    $document = $data['document'] ?? null;
    $role = strtolower($data['role'] ?? '');
    $canManagePrivate = !empty($data['can_manage_private']);
    $isPrivate = ($document['visibility'] ?? 'public') === 'private';
    $canEdit = !empty($data['can_edit']);
    $canDownload = !empty($data['can_download']);
    if (!$document) {
        echo '<div class="alert alert-danger m-4">Dokumen tidak ditemukan.</div>';
        return;
    }
?>
<style>
    .doc-detail-card {
        border-radius: 28px;
        overflow: hidden;
    }
    .info-box {
        border-radius: 22px;
        padding: 1.25rem;
        height: 100%;
    }
    .info-box label {
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--text-secondary);
    }
    .info-box .value {
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--text-primary);
    }
    .file-box {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .file-box-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: rgba(59,130,246,.12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
</style>
<div class="mb-4">
    <div class="doc-detail-card content-box">
        <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="m-0">Detail Dokumen</h5>
                <small class="text-secondary">Informasi lengkap dari dokumen yang dipilih</small>
            </div>
            <a href="<?php echo APP_PATH; ?>/Documents/index" class="btn btn-outline-secondary btn-sm">← Kembali</a>
        </div>
        <div class="p-3 p-md-4">
            <div class="row g-3">
                <div class="col-12">
                    <div class="info-box content-box d-flex align-items-center gap-3">
                        <div class="file-box-icon flex-shrink-0"><?php echo $isPrivate ? '🔒' : '🔓'; ?></div>
                        <div class="flex-grow-1">
                            <label>Judul Dokumen</label>
                            <div class="value"><?php echo htmlspecialchars($document['title']); ?></div>
                            <div class="meta"><?php echo htmlspecialchars($document['file_name']); ?> • <?php echo number_format(($document['file_size'] ?? 0) / 1024, 2); ?> KB</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-box content-box">
                        <label>Status</label>
                        <div class="value">
                            <span class="badge <?php echo $isPrivate ? 'bg-warning text-dark' : 'bg-light text-dark'; ?>">
                                <?php echo ucfirst($document['visibility']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-box content-box">
                        <label>Diunggah</label>
                        <div class="value"><?php echo date('d M Y H:i', strtotime($document['created_at'])); ?></div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-box content-box">
                        <label>Diunggah oleh</label>
                        <div class="value">
                            <?php
                                $roleLabel = $document['role_name'] ?? '';
                                $roleLabel = $roleLabel !== '' ? ucfirst(strtolower($roleLabel)) : null;
                                echo htmlspecialchars($roleLabel ?? 'Peran tidak tersedia');
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <?php if ($canEdit): ?>
                    <a class="btn btn-outline-primary" href="<?php echo APP_PATH; ?>/Documents/edit/<?php echo (int) $document['id']; ?>">Edit</a>
                <?php endif; ?>
                <?php if ($canDownload): ?>
                    <a class="btn btn-primary" href="<?php echo APP_PATH; ?>/Documents/download/<?php echo (int) $document['id']; ?>" target="_blank">Download</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
