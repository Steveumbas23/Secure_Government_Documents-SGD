<?php
    $user = $data['user'] ?? null;
    $roles = $data['roles'] ?? [];
    if (!$user) {
        echo '<div class="alert alert-danger m-4">User tidak ditemukan.</div>';
        return;
    }
?>
<div class="mb-4">
    <div class="bg-white rounded-3 shadow content-box">
        <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="m-0">Edit User</h5>
            <a href="<?php echo APP_PATH; ?>/Users/index" class="btn btn-outline-secondary btn-sm">← Kembali</a>
        </div>
        <form class="p-3 p-md-4" method="POST" action="<?php echo APP_PATH; ?>/Users/update">
            <input type="hidden" name="id" value="<?php echo (int) $user['id']; ?>">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select class="form-select" name="role_id" required>
                    <option value="">Pilih role</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?php echo (int) $role['id']; ?>" <?php echo ((int) $user['role_id'] === (int) $role['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($role['role_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?php echo APP_PATH; ?>/Users/index" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
