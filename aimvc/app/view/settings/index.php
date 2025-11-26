<style>
    .settings-avatar-preview {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid var(--border-color);
        box-shadow: 0 8px 20px rgba(15,23,42,.15);
        background: var(--bg-surface);
    }
    .settings-avatar-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .theme-switch {
        position: relative;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }
    .theme-switch input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .theme-switch .switch-track {
        width: 86px;
        height: 38px;
        border-radius: 999px;
        background: rgba(15,23,42,.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 .5rem;
        position: relative;
        transition: background .3s ease;
        font-size: 1rem;
    }
    body.theme-dark .theme-switch .switch-track {
        background: rgba(255,255,255,.08);
    }
    .theme-switch .switch-icon {
        z-index: 1;
        opacity: .6;
        transition: opacity .3s ease;
    }
    .theme-switch .switch-handle {
        position: absolute;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        left: 4px;
        box-shadow: 0 8px 20px rgba(15,23,42,.25);
        transition: transform .3s ease, background .3s ease;
    }
    body.theme-dark .theme-switch .switch-handle {
        background: #0f172a;
        box-shadow: 0 8px 25px rgba(0,0,0,.6);
    }
    .theme-switch input:checked ~ .switch-track .switch-handle {
        transform: translateX(46px);
    }
    .theme-switch input:checked ~ .switch-track .moon {
        opacity: 1;
    }
    .theme-switch input:not(:checked) ~ .switch-track .sun {
        opacity: 1;
    }
    .settings-section {
        max-width: 920px;
        margin: 0 auto;
    }
    .settings-section + .settings-section {
        margin-top: 2rem;
    }
    .password-field {
        position: relative;
    }
    .password-field input {
        padding-right: 3rem;
    }
    .password-toggle {
        position: absolute;
        top: 50%;
        right: .75rem;
        transform: translateY(-50%);
        height: 32px;
        width: 32px;
        border: none;
        border-radius: 50%;
        background: rgba(0,0,0,0.04);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background .2s ease;
        color: #333;
    }
    body.theme-dark .password-toggle {
        background: rgba(255,255,255,0.08);
        color: #e9ecef;
    }
    .password-toggle:hover {
        background: rgba(0,0,0,0.08);
    }
    .password-toggle svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .password-toggle .icon-eye-closed { display: none; }
    .password-toggle[data-state="visible"] .icon-eye-open { display: none; }
    .password-toggle[data-state="visible"] .icon-eye-closed { display: inline; }
</style>
<?php
$flash = $data['flash'] ?? [];
$user = $data['user'] ?? null;
$defaultLight = APP_PATH . '/img/profileH.png';
$defaultDark = APP_PATH . '/img/profileP.png';
$currentAvatarPath = $user['avatar_path'] ?? null;
$hasCustomAvatar = !empty($currentAvatarPath);
$currentAvatarUrl = $hasCustomAvatar ? APP_PATH . $currentAvatarPath : $defaultLight;
?>
<div class="mb-4">
    <?php if (!empty($flash['errors'])): ?>
        <div class="alert alert-danger mb-3" role="alert">
            <?php echo implode('<br>', array_map('htmlspecialchars', $flash['errors'])); ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($flash['success'])): ?>
        <div class="alert alert-success mb-3" role="alert">
            <?php echo htmlspecialchars($flash['success']); ?>
        </div>
    <?php endif; ?>
    <div class="row flex-column gx-0">
        <div class="col-12 settings-section">
            <div class="bg-white rounded-3 shadow content-box h-100">
                <div class="p-3 p-md-4 border-bottom"><h6 class="m-0">Appearance</h6></div>
                <div class="p-3 p-md-4">
                    <div class="mb-4 d-flex align-items-center gap-3">
                        <label class="theme-switch mb-0" aria-label="Switch theme">
                            <input type="checkbox" id="themeSwitchInput" data-theme-toggle>
                            <span class="switch-track">
                                <span class="switch-icon sun">☀️</span>
                                <span class="switch-handle"></span>
                                <span class="switch-icon moon">🌙</span>
                            </span>
                        </label>
                        <div>
                            <strong>Mode Tampilan</strong>
                            <small class="text-secondary d-block">Pilih light untuk pengalaman cerah atau dark untuk reduksi silau.</small>
                        </div>
                    </div>
                    <div>
                        <label class="form-label d-block">Foto Profil Header</label>
                        <div class="d-flex gap-3 flex-wrap align-items-center">
                            <div class="settings-avatar-preview">
                                <img src="<?php echo htmlspecialchars($currentAvatarUrl); ?>"
                                    data-avatar-image
                                    <?php if ($hasCustomAvatar): ?>
                                        data-custom-avatar="1"
                                    <?php else: ?>
                                        data-avatar-light="<?php echo htmlspecialchars($defaultLight); ?>"
                                        data-avatar-dark="<?php echo htmlspecialchars($defaultDark); ?>"
                                    <?php endif; ?>
                                    alt="Preview avatar" id="settingsAvatarImage">
                            </div>
                            <div class="d-flex flex-column gap-2 flex-grow-1">
                                <form class="d-flex gap-2 flex-wrap align-items-center" method="POST"
                                      action="<?php echo APP_PATH; ?>/Settings/updateAvatar"
                                      enctype="multipart/form-data" id="avatarUploadForm">
                                    <label class="btn btn-outline-secondary mb-0">
                                        Upload Baru
                                        <input type="file" class="visually-hidden" id="avatarUploadInput" name="avatar" accept="image/*" required>
                                    </label>
                                    <button type="submit" class="btn btn-primary">Simpan Foto</button>
                                </form>
                                <form method="POST" action="<?php echo APP_PATH; ?>/Settings/removeAvatar">
                                    <button type="submit" class="btn btn-outline-danger"
                                        <?php echo $hasCustomAvatar ? '' : 'disabled'; ?>>Hapus</button>
                                </form>
                            </div>
                        </div>
                        <small class="text-secondary d-block mt-2">Maksimal 2MB, format JPG, PNG, atau WEBP.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 settings-section">
            <div class="bg-white rounded-3 shadow content-box">
                <div class="p-3 p-md-4 border-bottom"><h6 class="m-0">Security</h6></div>
                <form class="p-3 p-md-4" method="POST" action="<?php echo APP_PATH; ?>/Settings/changePassword">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Password Lama</label>
                            <div class="password-field">
                                <input type="password" class="form-control" name="current_password" id="currentPasswordField" required>
                                <button type="button" class="password-toggle" data-toggle-target="currentPasswordField" aria-label="Toggle password visibility" data-state="hidden">
                                    <svg viewBox="0 0 24 24" class="icon-eye-open" aria-hidden="true">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg viewBox="0 0 24 24" class="icon-eye-closed" aria-hidden="true">
                                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.77 21.77 0 0 1 5.08-5.64"></path>
                                        <path d="M1 1l22 22"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Password Baru</label>
                            <div class="password-field">
                                <input type="password" class="form-control" name="new_password" id="newPasswordField" minlength="8" required>
                                <button type="button" class="password-toggle" data-toggle-target="newPasswordField" aria-label="Toggle password visibility" data-state="hidden">
                                    <svg viewBox="0 0 24 24" class="icon-eye-open" aria-hidden="true">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg viewBox="0 0 24 24" class="icon-eye-closed" aria-hidden="true">
                                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.77 21.77 0 0 1 5.08-5.64"></path>
                                        <path d="M1 1l22 22"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="password-field">
                                <input type="password" class="form-control" name="confirm_password" id="confirmPasswordField" minlength="8" required>
                                <button type="button" class="password-toggle" data-toggle-target="confirmPasswordField" aria-label="Toggle password visibility" data-state="hidden">
                                    <svg viewBox="0 0 24 24" class="icon-eye-open" aria-hidden="true">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg viewBox="0 0 24 24" class="icon-eye-closed" aria-hidden="true">
                                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.77 21.77 0 0 1 5.08-5.64"></path>
                                        <path d="M1 1l22 22"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <small class="text-secondary d-block mt-2">Gunakan kombinasi huruf besar, kecil, dan angka untuk keamanan maksimum.</small>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
(function(){
    var fileInput = document.getElementById('avatarUploadInput');
    var form = document.getElementById('avatarUploadForm');
    if (fileInput && form) {
        fileInput.addEventListener('change', function(){
            if (this.files && this.files.length) {
                form.submit();
            }
        });
    }
})();

(function(){
    document.querySelectorAll('.password-toggle').forEach(function(btn){
        btn.addEventListener('click', function(){
            var targetId = this.getAttribute('data-toggle-target');
            var field = document.getElementById(targetId);
            if (!field) return;
            var newState = field.type === 'password' ? 'text' : 'password';
            field.type = newState;
            this.setAttribute('data-state', newState === 'text' ? 'visible' : 'hidden');
        });
    });
})();
</script>
