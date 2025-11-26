<?php
class Upload extends Controller
{
    private $uploadModel;

    public function __construct() {
        require_once dirname(__DIR__) . '/model/UploadModel.php';
        $this->uploadModel = new UploadModel();
    }

    public function index() {
        $flash = $this->consumeFlash();
        $arr_data = [
            'title' => "Upload",
            'errors' => $flash['errors'] ?? [],
            'success' => $flash['success'] ?? null,
            'old' => $flash['old'] ?? []
        ];
        $this->display("template/header", $arr_data);
        $this->display("upload/index", $arr_data);
        $this->display("template/footer");
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Upload/index');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        $documentDate = trim($_POST['document_date'] ?? '');
        $documentTime = trim($_POST['document_time'] ?? '');
        $visibility = strtolower($_POST['visibility'] ?? 'public');
        $allowedVisibility = ['public', 'private'];

        $errors = [];

        if ($title === '') {
            $errors[] = 'Judul dokumen wajib diisi.';
        }

        if ($documentDate !== '') {
            $dateValid = DateTime::createFromFormat('Y-m-d', $documentDate) !== false;
            if (!$dateValid) {
                $errors[] = 'Tanggal dokumen tidak valid.';
            }
        } else {
            $documentDate = null;
        }

        if ($documentTime !== '') {
            $timeValid = DateTime::createFromFormat('H:i', $documentTime) !== false;
            if (!$timeValid) {
                $errors[] = 'Waktu dokumen tidak valid.';
            }
        } else {
            $documentTime = null;
        }

        if (!in_array($visibility, $allowedVisibility, true)) {
            $visibility = 'public';
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Silakan pilih file untuk diunggah.';
        }

        $file = $_FILES['file'] ?? null;
        $maxSize = 20 * 1024 * 1024; // 20MB
        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $allowedMime = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ];

        if ($file) {
            if ($file['size'] > $maxSize) {
                $errors[] = 'Ukuran file melebihi 20MB.';
            }

            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedExtensions, true)) {
                $errors[] = 'Format file tidak didukung.';
            }

            if ($file['type'] !== '' && !in_array($file['type'], $allowedMime, true)) {
                $errors[] = 'Tipe file tidak valid.';
            }
        }

        $old = [
            'title' => $title,
            'document_date' => $documentDate,
            'document_time' => $documentTime,
            'visibility' => $visibility
        ];

        if (!empty($errors)) {
            $this->setFlash([
                'errors' => $errors,
                'old' => $old
            ]);
            header('Location: ' . APP_PATH . '/Upload/index');
            exit;
        }

        $uploadDir = dirname(__DIR__) . '/storage/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $safeFilename = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $uploadDir . DIRECTORY_SEPARATOR . $safeFilename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->setFlash([
                'errors' => ['Gagal menyimpan file yang diunggah.'],
                'old' => $old
            ]);
            header('Location: ' . APP_PATH . '/Upload/index');
            exit;
        }

        $relativePath = 'storage/uploads/' . $safeFilename;
        $uploadedBy = $_SESSION['user']['id'] ?? null;

        try {
            $this->uploadModel->create([
                'title' => $title,
                'document_date' => $documentDate,
                'document_time' => $documentTime,
                'visibility' => $visibility,
                'file_name' => $file['name'],
                'file_path' => $relativePath,
                'file_size' => $file['size'],
                'mime_type' => $file['type'] ?: 'application/octet-stream',
                'uploaded_by' => $uploadedBy
            ]);
        } catch (Exception $e) {
            @unlink($destination);
            $this->setFlash([
                'errors' => ['Gagal menyimpan data upload ke database.'],
                'old' => $old
            ]);
            header('Location: ' . APP_PATH . '/Upload/index');
            exit;
        }

        $this->setFlash([
            'success' => 'Dokumen berhasil diunggah.',
        ]);
        header('Location: ' . APP_PATH . '/Upload/index');
        exit;
    }

    private function setFlash(array $payload): void
    {
        $_SESSION['upload_flash'] = $payload;
    }

    private function consumeFlash(): array
    {
        $flash = $_SESSION['upload_flash'] ?? [];
        unset($_SESSION['upload_flash']);
        return $flash;
    }
}
?>


