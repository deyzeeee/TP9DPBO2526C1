<?php
declare(strict_types=1);

class DB {
    private string $host = "localhost";
    private string $db_name = "mvp_kandidat_db";
    private string $username = "root";
    private string $password = "";
    private ?PDO $conn = null;
    private ?PDOStatement $result = null;

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        $this->host = $host;
        $this->db_name = $db_name;
        $this->username = $username;
        $this->password = $password;
        $this->conn = $this->connect();
    }

    public function connect(): PDO {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            return new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            throw new RuntimeException("Koneksi database gagal diproses.", 0, $e);
        }
    }

    /**
     * Menjalankan prepared statement PDO dengan parameter terikat.
     *
     * @param string $query
     * @param array<string|int, mixed> $params
     * @return PDOStatement
     */
    public function executeQuery(string $query, array $params = []): PDOStatement {
        if ($this->conn === null) {
            throw new RuntimeException("Tidak ada koneksi database aktif.");
        }
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $this->result = $stmt;
            return $stmt;
        } catch (PDOException $e) {
            $driverCode = (int)($e->errorInfo[1] ?? 0);
            throw new RuntimeException("Operasi database gagal dijalankan.", $driverCode, $e);
        }
    }

    /**
     * Mengambil seluruh baris hasil query terakhir.
     *
     * @return list<array<string, mixed>>
     */
    public function getAllResult(): array {
        if ($this->result === null) {
            return [];
        }
        /** @var list<array<string, mixed>> $rows */
        $rows = $this->result->fetchAll(PDO::FETCH_ASSOC);
        return $rows;
    }

    public function beginTransaction(): void {
        if ($this->conn !== null && !$this->conn->inTransaction()) {
            $this->conn->beginTransaction();
        }
    }

    public function commit(): void {
        if ($this->conn !== null && $this->conn->inTransaction()) {
            $this->conn->commit();
        }
    }

    public function rollBack(): void {
        if ($this->conn !== null && $this->conn->inTransaction()) {
            $this->conn->rollBack();
        }
    }

    public function close(): void {
        $this->result = null;
        $this->conn = null;
    }
}
