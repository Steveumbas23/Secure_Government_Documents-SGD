<?php
class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getRoles(): array
    {
        $stmt = $this->db->query("SELECT id, role_name FROM roles ORDER BY role_name ASC");
        return $stmt->fetchAll() ?: [];
    }

    public function roleExists(int $roleId): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM roles WHERE id = :id");
        $stmt->execute(['id' => $roleId]);
        return (bool) $stmt->fetchColumn();
    }

    public function findRoleIdBySlug(string $slug): ?int
    {
        $stmt = $this->db->prepare("SELECT id FROM roles WHERE LOWER(role_name) = :slug LIMIT 1");
        $stmt->execute(['slug' => strtolower($slug)]);
        $row = $stmt->fetch();
        return $row ? (int) $row['id'] : null;
    }

    public function getUserByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.role_name, ur.role_id
            FROM users u
            JOIN user_role ur ON ur.user_id = u.id
            JOIN roles r ON r.id = ur.role_id
            WHERE u.email = :email
            LIMIT 1
        ");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function registerUser(string $fullName, string $email, string $passwordHash, int $roleId): int
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO users (full_name, email, password_hash, is_active)
                VALUES (:full_name, :email, :password_hash, 1)
            ");
            $stmt->execute([
                'full_name' => $fullName,
                'email' => $email,
                'password_hash' => $passwordHash
            ]);

            $userId = (int) $this->db->lastInsertId();

            $stmtRole = $this->db->prepare("
                INSERT INTO user_role (user_id, role_id, assigned_at)
                VALUES (:user_id, :role_id, NOW())
            ");
            $stmtRole->execute([
                'user_id' => $userId,
                'role_id' => $roleId
            ]);

            $this->db->commit();
            return $userId;
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function createOtp(int $userId, string $otpCode, int $ttlMinutes = 10): int
    {
        $ttlSeconds = max(1, $ttlMinutes * 60);

        $stmt = $this->db->prepare("
            INSERT INTO admin_otp (user_id, otp_code, expires_at)
            VALUES (
                :user_id,
                :otp_code,
                FROM_UNIXTIME(UNIX_TIMESTAMP(UTC_TIMESTAMP()) + :ttl_seconds)
            )
        ");
        $stmt->execute([
            'user_id' => $userId,
            'otp_code' => $otpCode,
            'ttl_seconds' => $ttlSeconds
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getActiveOtp(int $userId, string $otpCode): ?array
    {
        $normalizedCode = ltrim($otpCode, '0');
        if ($normalizedCode === '') {
            $normalizedCode = '0';
        }

        $stmt = $this->db->prepare("
            SELECT * FROM admin_otp
            WHERE user_id = :user_id
              AND verified_at IS NULL
              AND expires_at >= UTC_TIMESTAMP()
              AND (otp_code = :code_exact OR otp_code = :code_numeric)
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([
            'user_id' => $userId,
            'code_exact' => $otpCode,
            'code_numeric' => $normalizedCode
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function markOtpVerified(int $otpId): void
    {
        $stmt = $this->db->prepare("
            UPDATE admin_otp
            SET verified_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute(['id' => $otpId]);
    }

    public function getAllUsers(): array
    {
        $stmt = $this->db->query("
            SELECT u.id, u.full_name, u.email, r.role_name
            FROM users u
            LEFT JOIN user_role ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            ORDER BY u.full_name ASC
        ");
        return $stmt->fetchAll() ?: [];
    }

    public function getUserWithRoleById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.role_name, ur.role_id
            FROM users u
            LEFT JOIN user_role ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            WHERE u.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateUser(int $id, string $fullName, string $email, int $roleId): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("
                UPDATE users
                SET full_name = :full_name,
                    email = :email
                WHERE id = :id
            ");
            $stmt->execute([
                'full_name' => $fullName,
                'email' => $email,
                'id' => $id
            ]);

            $stmtRole = $this->db->prepare("
                INSERT INTO user_role (user_id, role_id, assigned_at)
                VALUES (:user_id, :role_id, NOW())
                ON DUPLICATE KEY UPDATE role_id = VALUES(role_id), assigned_at = NOW()
            ");
            $stmtRole->execute([
                'user_id' => $id,
                'role_id' => $roleId
            ]);

            $this->db->commit();
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET password_hash = :password_hash
            WHERE id = :id
        ");
        $stmt->execute([
            'password_hash' => $passwordHash,
            'id' => $id
        ]);
    }

    public function updateAvatarPath(int $id, ?string $path): void
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET avatar_path = :avatar_path
            WHERE id = :id
        ");
        $stmt->execute([
            'avatar_path' => $path,
            'id' => $id
        ]);
    }

    public function deleteUser(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
?>
