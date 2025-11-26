<?php
class Documents extends Controller
{
    private $documentModel;
    private $currentUser;
    private $currentRole;

    public function __construct() {
        require_once dirname(__DIR__) . '/model/DocumentModel.php';
        $this->documentModel = new DocumentModel();
        $this->currentUser = $_SESSION['user'] ?? null;
        if (!$this->currentUser) {
            header('Location: ' . APP_PATH . '/Auth/signin');
            exit;
        }
        $this->currentRole = strtolower($this->currentUser['role'] ?? '');
    }

    private function canManagePrivate(): bool
    {
        return in_array($this->currentRole, ['admin', 'supervisor'], true);
    }

    private function canEditDocument(array $document): bool
    {
        if ($this->currentRole === 'staff') {
            return ($document['visibility'] ?? 'public') === 'public';
        }
        return true;
    }

    private function canDeleteDocument(array $document): bool
    {
        return $this->canManagePrivate();
    }

    private function setFlash(array $payload): void
    {
        $_SESSION['doc_flash'] = $payload;
    }

    private function consumeFlash(): array
    {
        $flash = $_SESSION['doc_flash'] ?? [];
        unset($_SESSION['doc_flash']);
        return $flash;
    }

    public function index() {
        $flash = $this->consumeFlash();
        $search = trim($_GET['q'] ?? '');
        $visibility = trim($_GET['visibility'] ?? '');

        if ($this->currentRole === 'staff') {
            $visibility = 'public';
        }

        $documents = $this->documentModel->getDocuments($search, $visibility, 100);

        $arr_data = [
            'title' => "Documents",
            'documents' => $documents,
            'filters' => [
                'q' => $search,
                'visibility' => $visibility
            ],
            'role' => $this->currentRole,
            'flash' => $flash
        ];

        $this->display("template/header", $arr_data);
        $this->display("documents/index", $arr_data);
        $this->display("template/footer");
    }

    public function view($id = null)
    {
        $document = $this->loadDocument($id, true);
        $arr_data = [
            'title' => 'Detail Dokumen',
            'document' => $document,
            'role' => $this->currentRole,
            'can_manage_private' => $this->canManagePrivate(),
            'can_edit' => $this->canEditDocument($document),
            'can_download' => ($this->currentRole !== 'staff')
        ];
        $this->display("template/header", $arr_data);
        $this->display("documents/view", $arr_data);
        $this->display("template/footer");
    }

    public function edit($id = null)
    {
        $flash = $this->consumeFlash();
        $document = $this->loadDocument($id, true);
        if (!$this->canEditDocument($document)) {
            $this->setFlash(['errors' => ['Anda tidak memiliki izin untuk mengedit dokumen ini.']]);
            header('Location: ' . APP_PATH . '/Documents/index');
            exit;
        }
        $arr_data = [
            'title' => 'Edit Dokumen',
            'document' => $document,
            'role' => $this->currentRole,
            'can_manage_private' => $this->canManagePrivate(),
            'flash' => $flash
        ];
        $this->display("template/header", $arr_data);
        $this->display("documents/edit", $arr_data);
        $this->display("template/footer");
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_PATH . '/Documents/index');
            exit;
        }
        $id = (int) ($_POST['id'] ?? 0);
        $document = $this->loadDocument($id, true);
        if (!$this->canEditDocument($document)) {
            $this->setFlash(['errors' => ['Anda tidak memiliki izin untuk mengedit dokumen ini.']]);
            header('Location: ' . APP_PATH . '/Documents/index');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        $documentDate = trim($_POST['document_date'] ?? '');
        $documentTime = trim($_POST['document_time'] ?? '');
        $visibility = trim($_POST['visibility'] ?? 'public');

        $errors = [];
        if ($title === '') {
            $errors[] = 'Judul dokumen wajib diisi.';
        }
        if ($documentDate !== '' && !DateTime::createFromFormat('Y-m-d', $documentDate)) {
            $errors[] = 'Tanggal dokumen tidak valid.';
        }
        if ($documentTime !== '' && !DateTime::createFromFormat('H:i', $documentTime)) {
            $errors[] = 'Waktu dokumen tidak valid.';
        }
        if (!in_array($visibility, ['public', 'private'], true)) {
            $visibility = 'public';
        }
        if ($visibility === 'private' && !$this->canManagePrivate()) {
            $visibility = 'public';
        }

        if (!empty($errors)) {
            $this->setFlash(['errors' => $errors]);
            header('Location: ' . APP_PATH . '/Documents/edit/' . $id);
            exit;
        }

        $this->documentModel->updateDocument($id, [
            'title' => $title,
            'document_date' => $documentDate !== '' ? $documentDate : null,
            'document_time' => $documentTime !== '' ? $documentTime : null,
            'visibility' => $visibility
        ]);

        $this->setFlash(['success' => 'Dokumen berhasil diperbarui.']);
        header('Location: ' . APP_PATH . '/Documents/index');
        exit;
    }

    public function delete($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === null || !ctype_digit((string) $id)) {
            header('Location: ' . APP_PATH . '/Documents/index');
            exit;
        }
        $document = $this->loadDocument((int) $id, true);
        if (!$this->canDeleteDocument($document)) {
            $this->setFlash(['errors' => ['Anda tidak memiliki izin untuk menghapus dokumen ini.']]);
            header('Location: ' . APP_PATH . '/Documents/index');
            exit;
        }

        $filePath = $document['file_path'] ?? '';
        if ($filePath !== '') {
            $absolutePath = dirname(__DIR__) . '/' . ltrim($filePath, '/');
            if (is_file($absolutePath)) {
                @unlink($absolutePath);
            }
        }

        $this->documentModel->deleteDocument((int) $id);
        $this->setFlash(['success' => 'Dokumen berhasil dihapus.']);
        header('Location: ' . APP_PATH . '/Documents/index');
        exit;
    }

    public function download($id = null)
    {
        $document = $this->loadDocument($id, true);
        if ($this->currentRole === 'staff') {
            http_response_code(403);
            echo "Akses download dibatasi untuk staf.";
            exit;
        }

        $relativePath = $document['file_path'] ?? '';
        if ($relativePath === '') {
            http_response_code(404);
            echo "Dokumen tidak memiliki file.";
            exit;
        }

        $absolutePath = dirname(__DIR__) . '/' . ltrim($relativePath, '/');
        if (!is_file($absolutePath)) {
            http_response_code(404);
            echo "File dokumen tidak ditemukan.";
            exit;
        }

        $mimeType = $document['mime_type'] ?: 'application/octet-stream';
        $downloadName = $document['file_name'] ?: basename($absolutePath);

        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($absolutePath));
        header('Content-Disposition: attachment; filename="' . basename($downloadName) . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        readfile($absolutePath);
        exit;
    }

    private function loadDocument($id, bool $requireAccess): array
    {
        if ($id === null || !ctype_digit((string) $id)) {
            http_response_code(400);
            echo "ID dokumen tidak valid.";
            exit;
        }
        $document = $this->documentModel->findById((int) $id);
        if (!$document) {
            http_response_code(404);
            echo "Dokumen tidak ditemukan.";
            exit;
        }
        if ($requireAccess && ($document['visibility'] ?? 'public') === 'private' && !$this->canManagePrivate()) {
            http_response_code(403);
            echo "Anda tidak memiliki akses ke dokumen ini.";
            exit;
        }
        return $document;
    }
}
?>
