<?php
class Users extends Controller
{
    private $currentUser;
    private $userModel;

    public function __construct() {
        require_once dirname(__DIR__) . '/model/UserModel.php';
        $this->userModel = new UserModel();
        $this->currentUser = $_SESSION['user'] ?? null;
    }

    private function ensureAdmin(): void
    {
        $role = strtolower($this->currentUser['role'] ?? '');
        if ($role !== 'admin') {
            header('Location: ' . APP_PATH);
            exit;
        }
    }

    private function setFlash(array $payload): void
    {
        $_SESSION['user_flash'] = $payload;
    }

    private function consumeFlash(): array
    {
        $flash = $_SESSION['user_flash'] ?? [];
        unset($_SESSION['user_flash']);
        return $flash;
    }

    public function index() {
        $this->ensureAdmin();
        $flash = $this->consumeFlash();
        $arr_data = [
            'title' => "Users",
            'users' => $this->userModel->getAllUsers(),
            'flash' => $flash
        ];
        $this->display("template/header", $arr_data);
        $this->display("users/index", $arr_data);
        $this->display("template/footer");
    }

    public function edit($id = null)
    {
        $this->ensureAdmin();
        if ($id === null || !ctype_digit((string) $id)) {
            $this->setFlash(['errors' => ['User tidak ditemukan.']]);
            header('Location: ' . APP_PATH . '/Users/index');
            exit;
        }

        $user = $this->userModel->getUserWithRoleById((int) $id);
        if (!$user) {
            $this->setFlash(['errors' => ['User tidak ditemukan.']]);
            header('Location: ' . APP_PATH . '/Users/index');
            exit;
        }

        $arr_data = [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => $this->userModel->getRoles()
        ];
        $this->display("template/header", $arr_data);
        $this->display("users/edit", $arr_data);
        $this->display("template/footer");
    }

    public function update()
    {
        $this->ensureAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Users/index');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $roleId = (int) ($_POST['role_id'] ?? 0);

        $errors = [];
        if ($id <= 0 || !$this->userModel->getUserWithRoleById($id)) {
            $errors[] = 'User tidak ditemukan.';
        }
        if ($fullName === '') {
            $errors[] = 'Nama wajib diisi.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email tidak valid.';
        }
        if ($roleId <= 0 || !$this->userModel->roleExists($roleId)) {
            $errors[] = 'Role wajib dipilih.';
        }
        if (!empty($errors)) {
            $this->setFlash(['errors' => $errors]);
            header('Location: ' . APP_PATH . '/Users/edit/' . $id);
            exit;
        }

        try {
            $this->userModel->updateUser($id, $fullName, $email, $roleId);
            $this->setFlash(['success' => 'User berhasil diperbarui.']);
        } catch (Exception $e) {
            $this->setFlash(['errors' => ['Gagal memperbarui user.']]);
        }
        header('Location: ' . APP_PATH . '/Users/index');
        exit;
    }

    public function delete($id = null)
    {
        $this->ensureAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === null || !ctype_digit((string) $id)) {
            header('Location: ' . APP_PATH . '/Users/index');
            exit;
        }

        $userId = (int) $id;
        if ($this->currentUser && (int) $this->currentUser['id'] === $userId) {
            $this->setFlash(['errors' => ['Tidak dapat menghapus akun sendiri.']]);
            header('Location: ' . APP_PATH . '/Users/index');
            exit;
        }

        try {
            $this->userModel->deleteUser($userId);
            $this->setFlash(['success' => 'User berhasil dihapus.']);
        } catch (Exception $e) {
            $this->setFlash(['errors' => ['Gagal menghapus user.']]);
        }
        header('Location: ' . APP_PATH . '/Users/index');
        exit;
    }
}
?>


