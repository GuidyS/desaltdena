<?php

require_once __DIR__ . '/../config/config.php';

final class DatabaseSession implements SessionHandlerInterface
{
    private ?Connect $db = null;

    private function db(): Connect
    {
        return $this->db ??= new Connect();
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        $this->db = null;
        return true;
    }

    public function read(string $id): string|false
    {
        $statement = $this->db()->prepare(
            'SELECT data FROM sessions WHERE session_id = :id AND expires_at > UTC_TIMESTAMP()'
        );
        $statement->execute([':id' => $id]);
        $data = $statement->fetchColumn();
        return $data === false ? '' : $data;
    }

    public function write(string $id, string $data): bool
    {
        $expiresAt = gmdate('Y-m-d H:i:s', time() + (int)ini_get('session.gc_maxlifetime'));
        $statement = $this->db()->prepare(
            'INSERT INTO sessions (session_id, data, expires_at) VALUES (:id, :data, :expires_at)
             ON DUPLICATE KEY UPDATE data = :updated_data, expires_at = :updated_expires_at'
        );
        return $statement->execute([
            ':id' => $id,
            ':data' => $data,
            ':expires_at' => $expiresAt,
            ':updated_data' => $data,
            ':updated_expires_at' => $expiresAt,
        ]);
    }

    public function destroy(string $id): bool
    {
        $statement = $this->db()->prepare('DELETE FROM sessions WHERE session_id = :id');
        return $statement->execute([':id' => $id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        return $this->db()->exec('DELETE FROM sessions WHERE expires_at <= UTC_TIMESTAMP()');
    }
}
