<?php

class Connect extends PDO
{
    public function __construct()
    {
        $cloud = getenv('TIDB_HOST') !== false && getenv('TIDB_HOST') !== '';
        $host = ($cloud ? getenv('TIDB_HOST') : getenv('DB_HOST')) ?: 'db';
        $port = ($cloud ? getenv('TIDB_PORT') : getenv('DB_PORT')) ?: '3306';
        $name = ($cloud ? getenv('TIDB_DATABASE') : getenv('DB_NAME')) ?: 'sodium_tracking';
        $user = ($cloud ? getenv('TIDB_USER') : getenv('DB_USER')) ?: 'admin';
        $password = $cloud ? getenv('TIDB_PASSWORD') : getenv('DB_PASSWORD');

        if ($password === false || $password === '') {
            throw new RuntimeException('Database password is not configured');
        }

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        if ($cloud) {
            $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }

        parent::__construct(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $password,
            $options
        );
    }
}
