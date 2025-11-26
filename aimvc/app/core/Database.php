<?php
class Database
{
    private static $instance = null;
    private $pdo;
    private $dataDir = null;

    private function __construct()
    {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            $this->initializeSchema();
        } catch (PDOException $e) {
            $message = 'Koneksi database gagal. Periksa kredensial pada app/config/config.php atau file .env';
            throw new PDOException($message . ' | ' . $e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    private function initializeSchema(): void
    {
        // Pastikan tabel dasar tersedia agar aplikasi siap digunakan tanpa import manual.
        $this->ensureTable('users', <<<SQL
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    avatar_path VARCHAR(255) NULL DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
        $this->ensureColumn('users', 'avatar_path', 'VARCHAR(255) NULL DEFAULT NULL');

        $rolesCreated = $this->ensureTable('roles', <<<SQL
CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);

        $this->ensureTable('user_role', <<<SQL
CREATE TABLE user_role (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_role (user_id, role_id),
    CONSTRAINT fk_user_role_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_user_role_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);

        $this->ensureTable('admin_otp', <<<SQL
CREATE TABLE admin_otp (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    otp_code VARCHAR(6) NOT NULL,
    expires_at DATETIME NOT NULL,
    verified_at DATETIME NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_otp_user (user_id),
    CONSTRAINT fk_admin_otp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);

        $this->ensureTable('documents', <<<SQL
CREATE TABLE documents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    document_date DATE NULL,
    document_time TIME NULL,
    visibility ENUM('public','private') NOT NULL DEFAULT 'public',
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    uploaded_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_documents_visibility (visibility),
    CONSTRAINT fk_documents_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);

        if ($rolesCreated) {
            $this->seedDefaultRoles();
        }
    }

    private function ensureTable(string $table, string $createSql): bool
    {
        if ($this->tableExists($table)) {
            if ($this->tableHealthy($table)) {
                return false;
            }
            $this->dropTable($table);
        }

        try {
            $this->pdo->exec($createSql);
        } catch (PDOException $e) {
            if ($this->isTablespaceExistsError($e)) {
                $this->removeTablespaceArtifacts($table);
                $this->pdo->exec($createSql);
            } else {
                throw $e;
            }
        }
        return true;
    }

    private function ensureColumn(string $table, string $column, string $definition): void
    {
        if ($this->columnExists($table, $column)) {
            return;
        }
        $sql = sprintf(
            "ALTER TABLE %s ADD COLUMN %s %s",
            $this->quoteIdentifier($table),
            $this->quoteIdentifier($column),
            $definition
        );
        $this->pdo->exec($sql);
    }

    private function tableExists(string $table): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = :schema AND TABLE_NAME = :table
        ");
        $stmt->execute([
            'schema' => DB_NAME,
            'table' => $table
        ]);
        return (bool) $stmt->fetchColumn();
    }

    private function tableHealthy(string $table): bool
    {
        $sql = sprintf("SELECT 1 FROM %s LIMIT 1", $this->quoteIdentifier($table));
        try {
            $this->pdo->query($sql);
            return true;
        } catch (PDOException $e) {
            if ($this->isMissingTableError($e)) {
                return false;
            }
            throw $e;
        }
    }

    private function columnExists(string $table, string $column): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = :schema AND TABLE_NAME = :table AND COLUMN_NAME = :column
        ");
        $stmt->execute([
            'schema' => DB_NAME,
            'table' => $table,
            'column' => $column
        ]);
        return (bool) $stmt->fetchColumn();
    }

    private function dropTable(string $table): void
    {
        $sql = sprintf("DROP TABLE IF EXISTS %s", $this->quoteIdentifier($table));
        $this->pdo->exec($sql);
        $this->removeTablespaceArtifacts($table);
    }

    private function isMissingTableError(PDOException $e): bool
    {
        if ($e->getCode() === '42S02') {
            return true;
        }
        $errorInfo = $e->errorInfo ?? [];
        return isset($errorInfo[1]) && (int) $errorInfo[1] === 1932;
    }
    
    private function isTablespaceExistsError(PDOException $e): bool
    {
        if ($e->getCode() === 'HY000') {
            $errorInfo = $e->errorInfo ?? [];
            if (isset($errorInfo[1]) && (int) $errorInfo[1] === 1813) {
                return true;
            }
        }
        return false;
    }

    private function seedDefaultRoles(): void
    {
        $defaultRoles = ['Admin', 'Staff', 'Supervisor'];
        $stmt = $this->pdo->prepare("
            INSERT INTO roles (role_name)
            VALUES (:role_name)
            ON DUPLICATE KEY UPDATE role_name = VALUES(role_name)
        ");
        foreach ($defaultRoles as $role) {
            $stmt->execute(['role_name' => $role]);
        }
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '`' . str_replace('`', '``', $identifier) . '`';
    }

    private function removeTablespaceArtifacts(string $table): void
    {
        $schemaDir = $this->getSchemaDir();
        if (!$schemaDir) {
            return;
        }

        $candidates = [
            $schemaDir . DIRECTORY_SEPARATOR . $table . '.ibd',
            $schemaDir . DIRECTORY_SEPARATOR . $table . '.cfg',
            $schemaDir . DIRECTORY_SEPARATOR . $table . '.frm'
        ];

        foreach ($candidates as $file) {
            if ($file && file_exists($file)) {
                @unlink($file);
            }
        }
    }

    private function getSchemaDir(): ?string
    {
        $dataDir = $this->getDataDir();
        if (!$dataDir) {
            return null;
        }
        $schemaDir = $dataDir . DIRECTORY_SEPARATOR . DB_NAME;
        return is_dir($schemaDir) ? $schemaDir : null;
    }

    private function getDataDir(): ?string
    {
        if ($this->dataDir !== null) {
            return $this->dataDir;
        }

        try {
            $stmt = $this->pdo->query("SHOW VARIABLES LIKE 'datadir'");
            $row = $stmt->fetch();
            if ($row && isset($row['Value'])) {
                $dir = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $row['Value']), DIRECTORY_SEPARATOR);
                $this->dataDir = $dir;
                return $this->dataDir;
            }
        } catch (PDOException $e) {
            // ignore, fallback to null
        }

        $this->dataDir = null;
        return null;
    }
}
?>
