<?php
    $document = $data['document'] ?? null;
    $role = strtolower($data['role'] ?? '');
    $canManagePrivate = !empty($data['can_manage_private']);
    $flash = $data['flash'] ?? [];
    if (!$document) {
        echo '<div class="alert alert-danger m-4">Dokumen tidak ditemukan.</div>';
        return;
    }
?>
<div class="mb-4">
    <div class="bg-white rounded-3 shadow content-box">
        <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="m-0">Edit Dokumen</h5>
            <a href="<?php echo APP_PATH; ?>/Documents/index" class="btn btn-outline-secondary btn-sm">← Kembali</a>
        </div>
        <form class="p-3 p-md-4" method="POST" action="<?php echo APP_PATH; ?>/Documents/update">
            <?php if (!empty($flash['errors'])): ?>
                <div class="alert alert-danger mb-4"><?php echo implode('<br>', array_map('htmlspecialchars', $flash['errors'])); ?></div>
            <?php endif; ?>
            <input type="hidden" name="id" value="<?php echo (int) $document['id']; ?>">
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label">Judul Dokumen</label>
                    <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($document['title']); ?>" required>
                </div>
                <?php $docDate = $document['document_date'] ? date('Y-m-d', strtotime($document['document_date'])) : ''; ?>
                <?php $docTime = $document['document_time'] ? date('H:i', strtotime($document['document_time'])) : ''; ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="document_date" value="<?php echo htmlspecialchars($docDate); ?>">
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">Waktu</label>
                    <input type="time" class="form-control" name="document_time" value="<?php echo htmlspecialchars($docTime); ?>">
                </div>
            </div>
            <div class="mt-3">
                <label class="form-label d-block">Visibility</label>
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="visibility" id="visibilityPublic" value="public" <?php echo ($document['visibility'] === 'public') ? 'checked' : ''; ?>>
                    <label class="btn btn-outline-secondary" for="visibilityPublic">Public</label>

                    <?php if ($canManagePrivate): ?>
                    <input type="radio" class="btn-check" name="visibility" id="visibilityPrivate" value="private" <?php echo ($document['visibility'] === 'private') ? 'checked' : ''; ?>>
                    <label class="btn btn-outline-secondary" for="visibilityPrivate">Private</label>
                    <?php endif; ?>
                </div>
                <small class="text-secondary d-block mt-1">Staff hanya dapat menyimpan sebagai Public.</small>
            </div>
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?php echo APP_PATH; ?>/Documents/index" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
