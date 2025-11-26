<?php
    $documents = $data['documents'] ?? [];
    $flash = $data['flash'] ?? [];
    $role = strtolower($data['role'] ?? '');
?>
<style>
    .doc-card {
        border-radius: 28px;
    }
    .doc-filter input,
    .doc-filter select {
        border-radius: 14px;
    }
    .doc-list thead th {
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #94a3b8;
        border-bottom-color: rgba(15,23,42,.05);
    }
    .doc-list tbody tr {
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .doc-list tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15,23,42,.08);
    }
    .doc-badge {
        border-radius: 999px;
        padding: .3rem .9rem;
        font-size: .8rem;
    }
</style>
<div class="mb-4">
    <div class="doc-card content-box">
        <div class="p-3 p-md-4 border-bottom flex-column flex-md-row d-flex align-items-md-center justify-content-between gap-3">
            <div>
                <h5 class="m-0" data-i18n="docs_title">Documents</h5>
            </div>
            <form class="doc-filter d-flex gap-2 w-100 w-md-auto flex-wrap" method="GET" action="<?php echo APP_PATH; ?>/Documents/index">
                <div class="input-group" style="min-width:200px;">
                    <span class="input-group-text bg-transparent border-end-0">🔎</span>
                    <input type="text" name="q" class="form-control border-start-0" placeholder="Cari judul / nama file" value="<?php echo isset($data['filters']['q']) ? htmlspecialchars($data['filters']['q']) : ''; ?>" data-i18n="docs_search" data-doc-search-input>
                </div>
                <select class="form-select" name="visibility" style="max-width:180px;" data-doc-visibility>
                    <?php $visibility = $data['filters']['visibility'] ?? ''; ?>
                    <option value="">Semua status</option>
                    <option value="public" <?php echo $visibility === 'public' ? 'selected' : ''; ?>>Public</option>
                    <?php if ($role !== 'staff'): ?>
                    <option value="private" <?php echo $visibility === 'private' ? 'selected' : ''; ?>>Private</option>
                    <?php endif; ?>
                </select>
                <a href="<?php echo APP_PATH; ?>/Upload/index" class="btn btn-primary"><span data-i18n="upload_btn">⤴️ Upload</span></a>
            </form>
        </div>
        <div class="p-4">
            <?php if (!empty($flash['success'])): ?>
                <div class="alert alert-success mb-4"><?php echo htmlspecialchars($flash['success']); ?></div>
            <?php endif; ?>
            <?php if (!empty($flash['errors'])): ?>
                <div class="alert alert-danger mb-4"><?php echo implode('<br>', array_map('htmlspecialchars', $flash['errors'])); ?></div>
            <?php endif; ?>
            <?php if (empty($documents)): ?>
                <div class="text-center text-secondary py-4">Belum ada dokumen yang sesuai.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table doc-list align-middle m-0">
                        <thead>
                            <tr>
                                <th style="width:56px">#</th>
                                <th>Detail Dokumen</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Diperbarui</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($documents as $index => $doc): ?>
                        <?php $isPrivate = ($doc['visibility'] ?? 'public') === 'private';
                              $canManagePrivate = in_array($role, ['admin','supervisor'], true);
                              $canView = !$isPrivate || $canManagePrivate;
                              $canEdit = $canView && ($role !== 'staff' || !$isPrivate);
                              $canDownload = $canView && $role !== 'staff';
                              $canDelete = $canManagePrivate;
                              $titleText = (string) ($doc['title'] ?? '');
                              $fileNameText = (string) ($doc['file_name'] ?? '');
                              $rawRole = (string) ($doc['role_name'] ?? '');
                              $roleLabel = $rawRole !== '' ? ucfirst(strtolower($rawRole)) : '';
                              $ownerText = trim((string) ($doc['full_name'] ?? ''));
                              if ($ownerText === '') {
                                  $ownerText = $roleLabel !== '' ? $roleLabel : 'Pengguna';
                              }
                              $titleEncoded = htmlspecialchars(base64_encode($titleText), ENT_QUOTES);
                              $fileEncoded = htmlspecialchars(base64_encode($fileNameText), ENT_QUOTES);
                              $ownerEncoded = htmlspecialchars(base64_encode($ownerText), ENT_QUOTES);
                              $searchTokens = strtolower(
                                  implode(' ', array_filter([
                                      $titleText,
                                      $fileNameText,
                                      $ownerText,
                                      $roleLabel
                                  ]))
                              );
                        ?>
                        <tr data-doc-row data-search-text="<?php echo htmlspecialchars($searchTokens); ?>" data-doc-visibility-status="<?php echo htmlspecialchars($doc['visibility'] ?? 'public'); ?>">
                            <td class="fw-semibold text-secondary"><?php echo sprintf('%02d', $index + 1); ?></td>
                            <td>
                                <div class="d-flex align-items-start gap-2">
                                    <span class="fs-5" title="<?php echo $isPrivate ? 'Private' : 'Public'; ?>"><?php echo $isPrivate ? '🔒' : '🔓'; ?></span>
                                    <div>
                                        <div class="fw-semibold doc-search-field" data-doc-original="<?php echo $titleEncoded; ?>"><?php echo htmlspecialchars($titleText); ?></div>
                                        <small class="text-secondary d-block doc-search-field" data-doc-original="<?php echo $fileEncoded; ?>"><?php echo htmlspecialchars($fileNameText); ?></small>
                                        <small class="text-secondary"><?php echo number_format(($doc['file_size'] ?? 0) / 1024, 2); ?> KB • <?php echo strtoupper(pathinfo($doc['file_name'], PATHINFO_EXTENSION)); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold doc-search-field" data-doc-original="<?php echo $ownerEncoded; ?>"><?php echo htmlspecialchars($ownerText); ?></div>
                                <small class="text-secondary"><?php echo date('d M Y', strtotime($doc['created_at'])); ?></small>
                            </td>
                            <td>
                                <span class="doc-badge <?php echo $isPrivate ? 'bg-warning text-dark' : 'bg-light text-dark'; ?>"><?php echo ucfirst($doc['visibility']); ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold"><?php echo date('d M Y', strtotime($doc['created_at'])); ?></div>
                                <small class="text-secondary"><?php echo date('H:i', strtotime($doc['created_at'])); ?></small>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <?php if ($canView): ?>
                                        <a class="btn btn-sm btn-outline-secondary" href="<?php echo APP_PATH; ?>/Documents/view/<?php echo (int) $doc['id']; ?>">Lihat</a>
                                    <?php endif; ?>
                                    <?php if ($canEdit): ?>
                                        <a class="btn btn-sm btn-outline-primary" href="<?php echo APP_PATH; ?>/Documents/edit/<?php echo (int) $doc['id']; ?>">Edit</a>
                                    <?php endif; ?>
                                    <?php if ($canDownload): ?>
                                        <a class="btn btn-sm btn-outline-secondary" href="<?php echo APP_PATH; ?>/Documents/download/<?php echo (int) $doc['id']; ?>" target="_blank">Download</a>
                                    <?php endif; ?>
                                    <?php if ($canDelete): ?>
                                        <form method="POST" action="<?php echo APP_PATH; ?>/Documents/delete/<?php echo (int) $doc['id']; ?>" onsubmit="return confirm('Hapus dokumen ini?');">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center text-secondary py-4 d-none" data-doc-filter-empty>Tidak ada dokumen yang cocok dengan kata kunci tersebut.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php if (!empty($documents)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.querySelector('[data-doc-search-input]');
    var rows = Array.from(document.querySelectorAll('[data-doc-row]'));
    var emptyState = document.querySelector('[data-doc-filter-empty]');
    var highlightFields = Array.from(document.querySelectorAll('[data-doc-original]'));
    var visibilitySelect = document.querySelector('[data-doc-visibility]');

    var decodeBase64 = function (value) {
        if (!value) {
            return '';
        }
        try {
            var binary = atob(value);
            var percentEncoded = '';
            for (var i = 0; i < binary.length; i++) {
                var hex = binary.charCodeAt(i).toString(16);
                if (hex.length < 2) {
                    hex = '0' + hex;
                }
                percentEncoded += '%' + hex;
            }
            return decodeURIComponent(percentEncoded);
        } catch (err) {
            return '';
        }
    };

    highlightFields.forEach(function (field) {
        var originalEncoded = field.getAttribute('data-doc-original') || '';
        field.__docOriginalText = decodeBase64(originalEncoded);
    });

    var renderHighlight = function (element, text, normalizedTerm) {
        if (!normalizedTerm) {
            element.textContent = text;
            return;
        }
        if (!text) {
            element.textContent = '';
            return;
        }
        var normalizedText = text.toLowerCase();
        var termLength = normalizedTerm.length;
        var startIndex = 0;
        var fragment = document.createDocumentFragment();

        while (startIndex < text.length) {
            var matchIndex = normalizedText.indexOf(normalizedTerm, startIndex);
            if (matchIndex === -1) {
                fragment.appendChild(document.createTextNode(text.slice(startIndex)));
                break;
            }
            if (matchIndex > startIndex) {
                fragment.appendChild(document.createTextNode(text.slice(startIndex, matchIndex)));
            }
            var mark = document.createElement('mark');
            mark.className = 'doc-highlight';
            mark.textContent = text.slice(matchIndex, matchIndex + termLength);
            fragment.appendChild(mark);
            startIndex = matchIndex + termLength;
        }

        element.innerHTML = '';
        element.appendChild(fragment);
    };

    var applyHighlights = function (term) {
        var normalizedTerm = term;
        highlightFields.forEach(function (field) {
            var originalText = field.__docOriginalText;
            if (typeof originalText !== 'string') {
                originalText = '';
            }
            renderHighlight(field, originalText, normalizedTerm);
        });
    };

    var filterRows = function () {
        var term = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
        var selectedVisibility = visibilitySelect ? (visibilitySelect.value || '').toLowerCase() : '';
        var visibleCount = 0;
        rows.forEach(function (row) {
            var haystack = row.getAttribute('data-search-text') || '';
            var rowVisibility = (row.getAttribute('data-doc-visibility-status') || '').toLowerCase();
            var matchesSearch = term === '' || haystack.indexOf(term) !== -1;
            var matchesVisibility = selectedVisibility === '' || rowVisibility === selectedVisibility;
            var match = matchesSearch && matchesVisibility;
            row.style.display = match ? '' : 'none';
            if (match) {
                visibleCount++;
            }
        });
        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount !== 0);
        }
        applyHighlights(term);
    };

    if (searchInput) {
        searchInput.addEventListener('input', filterRows);
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    }

    if (visibilitySelect) {
        visibilitySelect.addEventListener('change', filterRows);
    }

    filterRows();
});
</script>
<?php endif; ?>
