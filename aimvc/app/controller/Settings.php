<?php
class Settings extends Controller
{
    private $currentUser;
    private $userModel;

    public function __construct() {
        $this->currentUser = $_SESSION['user'] ?? null;
        if (!$this->currentUser) {
            header('Location: ' . APP_PATH . '/Auth/signin');
            exit;
        }

        require_once dirname(__DIR__) . '/model/UserModel.php';
        $this->userModel = new UserModel();
    }

    public function index() {
        $flash = $this->consumeFlash();
        $userId = (int) ($this->currentUser['id'] ?? 0);
        $user = $userId > 0 ? $this->userModel->getUserWithRoleById($userId) : null;
        $arr_data = [
            'title' => "Settings",
            'flash' => $flash,
            'user' => $user
        ];
        $this->display("template/header", $arr_data);
        $this->display("settings/index", $arr_data);
        $this->display("template/footer");
    }

    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = [];
        if ($currentPassword === '') {
            $errors[] = 'Password lama wajib diisi.';
        }
        if ($newPassword === '' || strlen($newPassword) < 8) {
            $errors[] = 'Password baru minimal 8 karakter.';
        }
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Konfirmasi password tidak sesuai.';
        }
        if ($currentPassword !== '' && $currentPassword === $newPassword) {
            $errors[] = 'Password baru harus berbeda dari password lama.';
        }

        $userId = (int) ($this->currentUser['id'] ?? 0);
        $user = $userId > 0 ? $this->userModel->getUserWithRoleById($userId) : null;
        if (!$user) {
            $errors[] = 'User tidak ditemukan.';
        } elseif (!password_verify($currentPassword, $user['password_hash'] ?? '')) {
            $errors[] = 'Password lama yang dimasukkan tidak valid.';
        }

        if (!empty($errors)) {
            $this->setFlash(['errors' => $errors]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        try {
            $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
            $this->userModel->updatePassword($userId, $passwordHash);
            $this->setFlash(['success' => 'Password berhasil diperbarui.']);
        } catch (Exception $e) {
            $this->setFlash(['errors' => ['Gagal memperbarui password.']]);
        }

        header('Location: ' . APP_PATH . '/Settings/index');
        exit;
    }

    public function updateAvatar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
            $this->setFlash(['errors' => ['Silakan pilih file gambar untuk di-upload.']]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $file = $_FILES['avatar'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash(['errors' => ['Upload gagal. Silakan coba lagi.']]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $this->setFlash(['errors' => ['Ukuran maksimal avatar adalah 2MB.']]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $mime = mime_content_type($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        if (!isset($allowed[$mime])) {
            $this->setFlash(['errors' => ['Format file harus JPG, PNG, atau WEBP.']]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $userId = (int) ($this->currentUser['id'] ?? 0);
        $user = $userId > 0 ? $this->userModel->getUserWithRoleById($userId) : null;
        if (!$user) {
            $this->setFlash(['errors' => ['User tidak ditemukan.']]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $destDir = dirname(__DIR__) . '/../public/uploads/avatars';
        if (!is_dir($destDir)) {
            mkdir($destDir, 0777, true);
        }

        $fileName = sprintf('%d_%s.%s', $userId, bin2hex(random_bytes(8)), $allowed[$mime]);
        $destination = $destDir . '/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->setFlash(['errors' => ['Gagal menyimpan file upload.']]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $relativePath = '/uploads/avatars/' . $fileName;
        $this->deleteAvatarFile($user['avatar_path'] ?? null);
        $this->userModel->updateAvatarPath($userId, $relativePath);
        $_SESSION['user']['avatar'] = $relativePath;
        $this->currentUser['avatar'] = $relativePath;

        $this->setFlash(['success' => 'Foto profil berhasil diperbarui.']);
        header('Location: ' . APP_PATH . '/Settings/index');
        exit;
    }

    public function removeAvatar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $userId = (int) ($this->currentUser['id'] ?? 0);
        $user = $userId > 0 ? $this->userModel->getUserWithRoleById($userId) : null;
        if (!$user) {
            $this->setFlash(['errors' => ['User tidak ditemukan.']]);
            header('Location: ' . APP_PATH . '/Settings/index');
            exit;
        }

        $this->deleteAvatarFile($user['avatar_path'] ?? null);
        $this->userModel->updateAvatarPath($userId, null);
        $_SESSION['user']['avatar'] = null;
        $this->currentUser['avatar'] = null;

        $this->setFlash(['success' => 'Foto profil sudah direset ke default.']);
        header('Location: ' . APP_PATH . '/Settings/index');
        exit;
    }

    private function setFlash(array $payload): void
    {
        $_SESSION['settings_flash'] = $payload;
    }

    private function consumeFlash(): array
    {
        $flash = $_SESSION['settings_flash'] ?? [];
        unset($_SESSION['settings_flash']);
        return $flash;
    }

    private function deleteAvatarFile(?string $relativePath): void
    {
        if (!$relativePath || strpos($relativePath, '/uploads/avatars/') !== 0) {
            return;
        }
        $fullPath = dirname(__DIR__) . '/../public' . $relativePath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
?>
