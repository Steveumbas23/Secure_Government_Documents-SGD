<div class="mb-4">
    <div class="bg-white rounded-3 shadow content-box">
        <div class="p-3 p-md-4 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="m-0">Upload Document</h5>
            <small class="text-secondary">Maks. 20MB, PDF/DOCX/XLSX</small>
        </div>
        <div class="p-3 p-md-4">
<?php if (!empty($data['errors'])): ?>
            <div class="alert alert-danger mb-4">
                <?php echo implode('<br>', array_map('htmlspecialchars', $data['errors'])); ?>
            </div>
<?php endif; ?>
<?php if (!empty($data['success'])): ?>
            <div class="alert alert-success mb-4">
                <?php echo htmlspecialchars($data['success']); ?>
            </div>
<?php endif; ?>
            <form method="POST" action="<?php echo APP_PATH; ?>/Upload/store" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-12 col-lg-7">
                        <div class="mb-3">
                            <label class="form-label">Judul Dokumen</label>
                            <input type="text" class="form-control" name="title" placeholder="Masukkan judul dokumen" value="<?php echo isset($data['old']['title']) ? htmlspecialchars($data['old']['title']) : ''; ?>">
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">Tanggal Dokumen</label>
                                <input type="date" class="form-control" name="document_date" value="<?php echo isset($data['old']['document_date']) ? htmlspecialchars($data['old']['document_date']) : ''; ?>">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Waktu Dokumen</label>
                                <input type="time" class="form-control" name="document_time" value="<?php echo isset($data['old']['document_time']) ? htmlspecialchars($data['old']['document_time']) : ''; ?>">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label d-block">Visibility</label>
                            <div class="btn-group" role="group" aria-label="Visibility options">
                                <?php $visibility = $data['old']['visibility'] ?? 'public'; ?>
                                <input type="radio" class="btn-check" name="visibility" id="visibilityPublic" value="public" <?php echo $visibility === 'public' ? 'checked' : ''; ?>>
                                <label class="btn btn-outline-secondary" for="visibilityPublic">Public</label>

                                <input type="radio" class="btn-check" name="visibility" id="visibilityPrivate" value="private" <?php echo $visibility === 'private' ? 'checked' : ''; ?>>
                                <label class="btn btn-outline-secondary" for="visibilityPrivate">Private</label>
                            </div>
                            <small class="text-secondary d-block mt-1">Dokumen private hanya dapat dilihat oleh pengguna berizin.</small>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4">Simpan & Upload</button>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div id="dropzone" class="p-4 border rounded-3 text-center" style="border-style:dashed !important; transition: all 0.3s ease; cursor: pointer;">
                            <div class="h1 mb-2" id="dropzoneIcon">⤴️</div>
                            <div class="mb-2" id="dropzoneText">Tarik & letakkan file di sini</div>
                            <small class="text-secondary d-block mb-3">atau pilih file dari perangkat</small>
                            <input type="file" id="fileInput" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <div id="filePreview" class="mt-3" style="display: none;">
                                <div class="alert alert-info d-flex align-items-center justify-content-between">
                                    <span id="fileName"></span>
                                    <button type="button" class="btn-close" id="removeFile" aria-label="Remove"></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const removeFileBtn = document.getElementById('removeFile');
    const dropzoneIcon = document.getElementById('dropzoneIcon');
    const dropzoneText = document.getElementById('dropzoneText');

    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Highlight dropzone when item is dragged over it
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropzone.style.backgroundColor = 'rgba(13, 110, 253, 0.1)';
        dropzone.style.borderColor = '#0d6efd';
        dropzone.style.transform = 'scale(1.02)';
    }

    function unhighlight(e) {
        dropzone.style.backgroundColor = '';
        dropzone.style.borderColor = '';
        dropzone.style.transform = '';
    }

    // Handle dropped files
    dropzone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            handleFiles(files);
        }
    }

    // Handle file input change
    fileInput.addEventListener('change', function(e) {
        if (this.files.length > 0) {
            handleFiles(this.files);
        }
    });

    // Handle click on dropzone to trigger file input
    dropzone.addEventListener('click', function(e) {
        if (e.target !== fileInput && e.target !== removeFileBtn && !filePreview.contains(e.target)) {
            fileInput.click();
        }
    });

    function handleFiles(files) {
        const file = files[0];
        
        // Validate file size (20MB max)
        const maxSize = 20 * 1024 * 1024; // 20MB in bytes
        if (file.size > maxSize) {
            alert('File size exceeds 20MB limit. Please select a smaller file.');
            return;
        }

        // Validate file type
        const allowedTypes = ['.pdf', '.doc', '.docx', '.xls', '.xlsx'];
        const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
        
        if (!allowedTypes.includes(fileExtension)) {
            alert('Invalid file type. Please upload PDF, DOC, DOCX, XLS, or XLSX files only.');
            return;
        }

        // Set file to input
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInput.files = dataTransfer.files;

        // Show preview
        fileName.textContent = file.name + ' (' + formatFileSize(file.size) + ')';
        filePreview.style.display = 'block';
        dropzoneIcon.textContent = '📄';
        dropzoneText.textContent = 'File dipilih: ' + file.name;
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    // Remove file
    removeFileBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.value = '';
        filePreview.style.display = 'none';
        dropzoneIcon.textContent = '⤴️';
        dropzoneText.textContent = 'Tarik & letakkan file di sini';
    });
})();
</script>

