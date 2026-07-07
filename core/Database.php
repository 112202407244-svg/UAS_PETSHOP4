<?php

class Database
{
    private static ?self $instance = null;
    private ?PDO $connection = null;

    private function __construct()
    {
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
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            throw new RuntimeException('Koneksi database gagal: ' . $exception->getMessage(), 0, $exception);
        }

        return $this->connection;
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        $statement = $this->getConnection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function fetchOne(string $sql, array $params = []): array|false
    {
        $statement = $this->getConnection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetch();
    }

    public function execute(string $sql, array $params = []): bool
    {
        $statement = $this->getConnection()->prepare($sql);

        return $statement->execute($params);
    }
}
