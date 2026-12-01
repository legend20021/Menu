<?php
declare(strict_types=1);

final class DatabaseResult {
    private array $rows;
    private int $position = 0;
    public int $num_rows;

    public function __construct(array $rows) {
        $this->rows = $rows;
        $this->num_rows = count($this->rows);
    }

    public function fetch_assoc(): ?array {
        if (!isset($this->rows[$this->position])) return null;
        return $this->rows[$this->position++];
    }

    public function fetch_row(): ?array {
        $row = $this->fetch_assoc();
        return $row === null ? null : array_values($row);
    }

    public function fetch_all(int $mode = PDO::FETCH_ASSOC): array {
        $rows = array_slice($this->rows, $this->position);
        $this->position = count($this->rows);
        if ($mode === PDO::FETCH_NUM) return array_map('array_values', $rows);
        if ($mode === PDO::FETCH_COLUMN) return array_map(static fn(array $row): mixed => reset($row), $rows);
        return $rows;
    }
}

final class DatabaseConnection {
    private PDO $pdo;
    public int|string $insert_id = 0;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function prepare(string $sql): DatabaseStatement {
        return new DatabaseStatement($this, $this->pdo->prepare($sql));
    }

    public function query(string $sql): DatabaseResult {
        $statement = $this->pdo->query($sql);
        return new DatabaseResult($statement->fetchAll(PDO::FETCH_ASSOC));
    }

    public function begin_transaction(): bool {
        return $this->pdo->beginTransaction();
    }

    public function commit(): bool {
        return $this->pdo->commit();
    }

    public function rollback(): bool {
        return $this->pdo->rollBack();
    }

    public function real_escape_string(string $value): string {
        $quoted = $this->quote_sql_literal($value);
        if (strlen($quoted) < 2 || $quoted[0] !== "'" || substr($quoted, -1) !== "'") {
            throw new RuntimeException('No se pudo escapar el valor para la base de datos.');
        }
        return substr($quoted, 1, -1);
    }

    public function quote_sql_literal(string $value): string {
        $quoted = $this->pdo->quote($value);
        if (!is_string($quoted)) throw new RuntimeException('No se pudo entrecomillar el valor para la base de datos.');
        return $quoted;
    }

    public function rememberInsertId(string $sql): void {
        $this->insert_id = 0;
        if (preg_match('/^\s*INSERT\s+INTO\b/i', $sql)) {
            $id = $this->pdo->lastInsertId();
            if ($id !== false && $id !== '0') $this->insert_id = $id;
        }
    }
}

final class DatabaseStatement {
    private DatabaseConnection $connection;
    private PDOStatement $statement;
    private array $bound = [];
    private string $types = '';
    private ?DatabaseResult $result = null;
    public int $affected_rows = 0;

    public function __construct(DatabaseConnection $connection, PDOStatement $statement) {
        $this->connection = $connection;
        $this->statement = $statement;
    }

    public function bind_param(string $types, &...$values): bool {
        if (strlen($types) !== count($values)) {
            throw new InvalidArgumentException('La cantidad de tipos no coincide con los parámetros de la consulta.');
        }
        $this->types = $types;
        $this->bound = [];
        foreach ($values as &$value) $this->bound[] = &$value;
        unset($value);
        return true;
    }

    public function execute(): bool {
        foreach ($this->bound as $index => $value) {
            $type = match ($this->types[$index]) {
                'i' => PDO::PARAM_INT,
                'b' => PDO::PARAM_LOB,
                default => $value === null ? PDO::PARAM_NULL : PDO::PARAM_STR,
            };
            $this->statement->bindValue($index + 1, $value, $type);
        }
        $this->result = null;
        $this->connection->insert_id = 0;
        $this->statement->execute();
        $this->affected_rows = $this->statement->rowCount();
        $this->connection->rememberInsertId($this->statement->queryString);
        return true;
    }

    public function get_result(): DatabaseResult {
        if ($this->result === null) {
            $this->result = new DatabaseResult($this->statement->fetchAll(PDO::FETCH_ASSOC));
        }
        return $this->result;
    }

    public function close(): bool {
        return $this->statement->closeCursor();
    }
}
