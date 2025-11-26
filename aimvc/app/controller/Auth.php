<?php
class Auth extends Controller
{
    private $userModel;

    public function __construct()
    {
        require_once dirname(__DIR__) . '/model/UserModel.php';
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $this->signin();
    }

    public function signin()
    {
        $flash = $this->consumeFlash();

        $arr_data = [
            'title' => "Sign In",
            'errors' => $flash['errors'] ?? [],
            'info' => $flash['info'] ?? null,
            'success' => $flash['success'] ?? null,
            'old' => $flash['old'] ?? []
        ];

        $this->display("auth/signin", $arr_data);
    }

    public function signup()
    {
        $flash = $this->consumeFlash();
        $roles = $this->userModel->getRoles();
        $roleNames = array_map(function ($role) {
            return $role['role_name'];
        }, $roles);

        $roleNames = array_values(array_filter($roleNames, function ($name) {
            return strtolower($name) !== 'admin';
        }));

        if (empty($roleNames)) {
            $roleNames = ['Staff', 'Supervisor'];
        }

        $arr_data = [
            'title' => "Sign Up",
            'roles' => $roleNames,
            'errors' => $flash['errors'] ?? [],
            'success' => $flash['success'] ?? null,
            'old' => $flash['old'] ?? []
        ];

        $this->display("auth/signup", $arr_data);
    }

    public function processSignup()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Auth/signup');
            exit;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $roleSlug = strtolower(trim($_POST['role'] ?? ''));

        $errors = [];

        if ($fullName === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Konfirmasi password tidak sesuai.';
        }
        if ($roleSlug === '') {
            $errors[] = 'Silakan pilih role.';
        }
        if (empty($_POST['agree_terms'])) {
            $errors[] = 'Anda harus menyetujui kebijakan keamanan.';
        }

        $roleId = null;
        if ($roleSlug !== '') {
            if ($roleSlug === 'admin') {
                $errors[] = 'Registrasi admin tidak diizinkan melalui form ini.';
            } else {
                $roleId = $this->userModel->findRoleIdBySlug($roleSlug);
                if (!$roleId) {
                    $errors[] = 'Role tidak ditemukan di database.';
                }
            }
        }

        if ($email !== '' && $this->userModel->getUserByEmail($email)) {
            $errors[] = 'Email sudah terdaftar.';
        }

        if (!empty($errors)) {
            $this->setFlash([
                'errors' => $errors,
                'old' => [
                    'full_name' => $fullName,
                    'email' => $email,
                    'role' => $roleSlug,
                    'agree_terms' => !empty($_POST['agree_terms'])
                ]
            ]);
            header('Location: ' . APP_PATH . '/Auth/signup');
            exit;
        }

        try {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $this->userModel->registerUser($fullName, $email, $passwordHash, (int) $roleId);
        } catch (Exception $e) {
            $this->setFlash([
                'errors' => ['Terjadi kesalahan pada server saat menyimpan data.'],
                'old' => [
                    'full_name' => $fullName,
                    'email' => $email,
                    'role' => $roleSlug,
                    'agree_terms' => !empty($_POST['agree_terms'])
                ]
            ]);
            header('Location: ' . APP_PATH . '/Auth/signup');
            exit;
        }

        $this->setFlash([
            'success' => 'Registrasi berhasil. Silakan login.'
        ]);
        header('Location: ' . APP_PATH . '/Auth/signin');
        exit;
    }

    public function processSignin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Auth/signin');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Masukkan email yang valid.';
        }
        if ($password === '') {
            $errors[] = 'Password wajib diisi.';
        }

        $user = $email !== '' ? $this->userModel->getUserByEmail($email) : null;
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Email atau password salah.';
        }

        if (!empty($errors)) {
            $this->setFlash([
                'errors' => $errors,
                'old' => [
                    'email' => $email
                ]
            ]);
            header('Location: ' . APP_PATH . '/Auth/signin');
            exit;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role_name'],
            'avatar' => $user['avatar_path'] ?? null
        ];

        header('Location: ' . APP_PATH . '/Home');
        exit;
    }

    public function logout()
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        session_start();
        $this->setFlash([
            'success' => 'Anda telah keluar.'
        ]);
        header('Location: ' . APP_PATH . '/Auth/signin');
        exit;
    }

    private function setFlash(array $payload): void
    {
        $_SESSION['flash'] = $payload;
    }

    private function consumeFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }

    // ===========================
    // API ENDPOINT FOR POSTMAN
    // ===========================

    // POST - http://localhost/project/Auth/apiSignup
    public function apiSignup()
    {
        header("Content-Type: application/json");

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
            return;
        }

        echo json_encode($this->processSignupAPI());
    }

    // POST - http://localhost/project/Auth/apiSignin
    public function apiSignin()
    {
        header("Content-Type: application/json");

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
            return;
        }

        echo json_encode($this->processSigninAPI());
    }

    private function processSignupAPI()
    {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || $email === '' || $password === '' || $confirmPassword === '') {
            return ['status' => 'error', 'message' => 'Field tidak boleh kosong'];
        }

        if ($password !== $confirmPassword) {
            return ['status' => 'error', 'message' => 'Password tidak sama'];
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        try {
            $this->userModel->registerUser($fullName, $email, $passwordHash, 2);
            return ['status' => 'success', 'message' => 'Registrasi berhasil'];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Gagal menyimpan data'];
        }
    }

    private function processSigninAPI()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            return ['status' => 'error', 'message' => 'Email & Password wajib diisi'];
        }

        $user = $this->userModel->getUserByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['status' => 'error', 'message' => 'Login gagal'];
        }

        return ['status' => 'success', 'message' => 'Login berhasil', 'data' => $user];
    }
}
?>
