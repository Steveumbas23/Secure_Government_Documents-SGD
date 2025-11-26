<?php
class DocumentModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getStats(): array
    {
        $stats = [
            'total_documents' => 0,
            'uploaded_this_month' => 0,
            'private_documents' => 0,
            'total_users' => 0
        ];

        $stats['total_documents'] = (int) $this->db->query("SELECT COUNT(*) FROM documents")->fetchColumn();

        $stmt = $this->db->query("SELECT COUNT(*) FROM documents WHERE YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())");
        $stats['uploaded_this_month'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM documents WHERE visibility = :visibility");
        $stmt->execute(['visibility' => 'private']);
        $stats['private_documents'] = (int) $stmt->fetchColumn();

        $stats['total_users'] = (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();

        return $stats;
    }

    public function getRecentDocuments(int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT d.id, d.title, d.file_name, d.visibility, d.created_at, u.full_name, r.role_name
            FROM documents d
            LEFT JOIN users u ON u.id = d.uploaded_by
            LEFT JOIN user_role ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            ORDER BY d.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT d.*, u.full_name, r.role_name
            FROM documents d
            LEFT JOIN users u ON u.id = d.uploaded_by
            LEFT JOIN user_role ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            WHERE d.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateDocument(int $id, array $payload): void
    {
        $stmt = $this->db->prepare("
            UPDATE documents
            SET title = :title,
                document_date = :document_date,
                document_time = :document_time,
                visibility = :visibility
            WHERE id = :id
        ");
        $stmt->execute([
            'title' => $payload['title'],
            'document_date' => $payload['document_date'],
            'document_time' => $payload['document_time'],
            'visibility' => $payload['visibility'],
            'id' => $id
        ]);
    }

    public function deleteDocument(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM documents WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
    }

    public function getDocuments(string $search = '', string $visibility = '', int $limit = 50): array
    {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = '(d.title LIKE :search OR d.file_name LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        if ($visibility !== '' && in_array($visibility, ['public', 'private'], true)) {
            $conditions[] = 'd.visibility = :visibility';
            $params['visibility'] = $visibility;
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "
            SELECT d.*, u.full_name, r.role_name
            FROM documents d
            LEFT JOIN users u ON u.id = d.uploaded_by
            LEFT JOIN user_role ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            $where
            ORDER BY d.created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }

    public function getUploadLog(?string $startDate = null, ?string $endDate = null, ?int $userId = null, int $limit = 100): array
    {
        $conditions = [];
        $params = [];

        if ($startDate) {
            $conditions[] = 'd.created_at >= :start';
            $params['start'] = $startDate . ' 00:00:00';
        }

        if ($endDate) {
            $conditions[] = 'd.created_at <= :end';
            $params['end'] = $endDate . ' 23:59:59';
        }

        if ($userId) {
            $conditions[] = 'd.uploaded_by = :user';
            $params['user'] = $userId;
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "
            SELECT d.*, u.full_name, r.role_name
            FROM documents d
            LEFT JOIN users u ON u.id = d.uploaded_by
            LEFT JOIN user_role ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            $where
            ORDER BY d.created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }
}
?>
