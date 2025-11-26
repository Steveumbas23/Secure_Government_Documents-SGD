<?php
class UploadModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(array $payload): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO documents (
                title,
                document_date,
                document_time,
                visibility,
                file_name,
                file_path,
                file_size,
                mime_type,
                uploaded_by
            ) VALUES (
                :title,
                :document_date,
                :document_time,
                :visibility,
                :file_name,
                :file_path,
                :file_size,
                :mime_type,
                :uploaded_by
            )
        ");

        $stmt->execute([
            'title' => $payload['title'],
            'document_date' => $payload['document_date'],
            'document_time' => $payload['document_time'],
            'visibility' => $payload['visibility'],
            'file_name' => $payload['file_name'],
            'file_path' => $payload['file_path'],
            'file_size' => $payload['file_size'],
            'mime_type' => $payload['mime_type'],
            'uploaded_by' => $payload['uploaded_by'],
        ]);

        return (int) $this->db->lastInsertId();
    }
}
?>
