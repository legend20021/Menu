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
    private string $driver;
    public int|string $insert_id = 0;

    public function __construct(PDO $pdo, string $driver) {
        $this->pdo = $pdo;
        $this->driver = $driver;
    }

    public function prepare(string $sql): DatabaseStatement {
        return new DatabaseStatement($this, $this->pdo->prepare($this->translateSql($sql)));
    }

    public function query(string $sql): DatabaseResult {
        $statement = $this->pdo->query($this->translateSql($sql));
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

    private function convertDoubleQuotedLiterals(string $sql): string {
        $converted = '';
        $inSingleQuotedLiteral = false;
        $length = strlen($sql);
        for ($i = 0; $i < $length; $i++) {
            $character = $sql[$i];
            if ($character === "'" && $inSingleQuotedLiteral && $i + 1 < $length && $sql[$i + 1] === "'") {
                $converted .= "''";
                $i++;
                continue;
            }
            if ($character === "'" && !$inSingleQuotedLiteral) {
                $inSingleQuotedLiteral = true;
                $converted .= $character;
                continue;
            }
            if ($character === "'" && $inSingleQuotedLiteral) {
                $inSingleQuotedLiteral = false;
                $converted .= $character;
                continue;
            }
            if ($character === '"' && !$inSingleQuotedLiteral) {
                $literal = '';
                for ($i++; $i < $length && $sql[$i] !== '"'; $i++) $literal .= $sql[$i];
                $converted .= "'" . str_replace("'", "''", $literal) . "'";
                continue;
            }
            $converted .= $character;
        }
        return $converted;
    }

    public function rememberInsertId(PDOStatement $statement, string $sql): void {
        $this->insert_id = 0;
        if ($this->driver === 'pgsql' && preg_match('/^\s*INSERT\s+INTO\s+(users|categories|dishes|allergens|dish_options|dish_addons|restaurant_tables|reservations|table_orders|events)\b/i', $sql)) {
            $row = $statement->fetch(PDO::FETCH_ASSOC);
            if (is_array($row) && isset($row['id'])) $this->insert_id = $row['id'];
            return;
        }
        if (preg_match('/^\s*INSERT\s+INTO\b/i', $sql)) {
            $id = $this->pdo->lastInsertId();
            if ($id !== false && $id !== '0') $this->insert_id = $id;
        }
    }

    public function translateSql(string $sql): string {
        if ($this->driver !== 'pgsql') return $sql;

        if (preg_match("/^\\s*UPDATE\\s+reservations\\s+SET\\s+left_at\\s*=\\s*NOW\\s*\\(\\s*\\)\\s+WHERE\\s+table_id=\\?\\s+AND\\s+status='arrived'\\s+AND\\s+left_at\\s+IS\\s+NULL\\s+ORDER\\s+BY\\s+reservation_at\\s+DESC\\s+LIMIT\\s+1\\s*$/i", $sql)) {
            return "UPDATE reservations SET left_at=(CURRENT_TIMESTAMP AT TIME ZONE 'UTC') WHERE id=(SELECT id FROM reservations WHERE table_id=? AND status='arrived' AND left_at IS NULL ORDER BY reservation_at DESC LIMIT 1)";
        }
        if (preg_match("/^\\s*SHOW\\s+COLUMNS\\s+FROM\\s+`?([a-zA-Z0-9_]+)`?\\s+LIKE\\s+'([a-zA-Z0-9_]+)'\\s*$/i", $sql, $match)) {
            return "SELECT column_name AS \"Field\" FROM information_schema.columns WHERE table_schema=current_schema() AND table_name='" .
                $match[1] . "' AND column_name='" . $match[2] . "' ORDER BY ordinal_position";
        }
        if (preg_match("/^\\s*SHOW\\s+INDEX\\s+FROM\\s+`?([a-zA-Z0-9_]+)`?\\s+WHERE\\s+Key_name='([a-zA-Z0-9_]+)'\\s*$/i", $sql, $match)) {
            return "SELECT indexname FROM pg_indexes WHERE schemaname=current_schema() AND tablename='" .
                $match[1] . "' AND indexname='" . $match[2] . "'";
        }
        if (preg_match("/^\\s*SHOW\\s+INDEX\\s+FROM\\s+`?([a-zA-Z0-9_]+)`?\\s+WHERE\\s+Column_name='([a-zA-Z0-9_]+)'\\s+AND\\s+Non_unique=0\\s*$/i", $sql, $match)) {
            return "SELECT indexname FROM pg_indexes WHERE schemaname=current_schema() AND tablename='" .
                $match[1] . "' AND indexdef ILIKE '%(" . $match[2] . ")%'";
        }

        $sql = $this->convertDoubleQuotedLiterals($sql);
        $sql = preg_replace('/`([a-zA-Z0-9_]+)`/', '"$1"', $sql);
        $sql = preg_replace('/\s+AFTER\s+[a-zA-Z0-9_]+/i', '', $sql);
        $sql = preg_replace('/\s+ON\s+UPDATE\s+CURRENT_TIMESTAMP/i', '', $sql);
        $sql = preg_replace('/\b(?:ENGINE\s*=\s*\w+|DEFAULT\s+CHARSET\s*=\s*\w+|COLLATE\s*=\s*\w+)\b/i', '', $sql);
        $sql = preg_replace('/\b(?:INT|INTEGER)\s+UNSIGNED\s+AUTO_INCREMENT\b/i', 'INTEGER GENERATED BY DEFAULT AS IDENTITY', $sql);
        $sql = preg_replace('/\bBIGINT\s+UNSIGNED\s+AUTO_INCREMENT\b/i', 'BIGINT GENERATED BY DEFAULT AS IDENTITY', $sql);
        $sql = preg_replace('/\bBIGINT\s+UNSIGNED\b/i', 'BIGINT', $sql);
        $sql = preg_replace('/\b(?:INT|INTEGER)\s+UNSIGNED\b/i', 'INTEGER', $sql);
        $sql = preg_replace('/\bTINYINT(?:\s*\(\s*1\s*\))?\b/i', 'SMALLINT', $sql);
        $sql = preg_replace('/\b(?:LONGTEXT|MEDIUMTEXT|LONGBLOB|MEDIUMBLOB)\b/i', 'TEXT', $sql);
        $sql = preg_replace('/\bENUM\s*\([^)]*\)/i', 'VARCHAR(32)', $sql);
        $sql = preg_replace('/\bUNSIGNED\b/i', '', $sql);
        $sql = preg_replace('/,\s*KEY\s+[a-zA-Z0-9_]+\s*\([^)]*\)/i', '', $sql);

        if (preg_match('/^\s*ALTER\s+TABLE\s+([a-zA-Z0-9_]+)\s+ADD\s+KEY\s+([a-zA-Z0-9_]+)\s*\(([^)]+)\)/i', $sql, $match)) {
            return 'CREATE INDEX ' . $match[2] . ' ON ' . $match[1] . ' (' . $match[3] . ')';
        }
        $sql = preg_replace('/\bALTER\s+TABLE\s+([a-zA-Z0-9_]+)\s+ADD\s+UNIQUE\s+KEY\s+([a-zA-Z0-9_]+)\s*\(([^)]+)\)/i', 'ALTER TABLE $1 ADD CONSTRAINT $2 UNIQUE ($3)', $sql);
        $ignore = preg_match('/^\s*INSERT\s+IGNORE\s+INTO\b/i', $sql);
        $sql = preg_replace('/\bINSERT\s+IGNORE\s+INTO\b/i', 'INSERT INTO', $sql);

        if (preg_match('/\bINSERT\s+INTO\s+([a-zA-Z0-9_]+)/i', $sql, $insertMatch)) {
            $table = strtolower($insertMatch[1]);
            $targets = [
                'settings'=>'setting_key',
                'restaurant_tables'=>'code',
                'reservations'=>'public_key',
                'day_reports'=>'record_id',
                'events'=>'client_event_id',
            ];
            if (stripos($sql, 'ON DUPLICATE KEY UPDATE') !== false) {
                $target = $targets[$table] ?? null;
                if ($target === null) throw new RuntimeException('No se pudo traducir la clave de actualización para la tabla ' . $table . '.');
                $sql = preg_replace('/\bON\s+DUPLICATE\s+KEY\s+UPDATE\b/i', 'ON CONFLICT (' . $target . ') DO UPDATE SET', $sql);
                $sql = preg_replace('/VALUES\s*\(\s*([a-zA-Z0-9_]+)\s*\)/i', 'EXCLUDED.$1', $sql);
                $sql = preg_replace('/LAST_INSERT_ID\s*\(\s*id\s*\)/i', $table . '.id', $sql);
            } elseif ($ignore) {
                $sql = rtrim($sql, " \t\n\r\0\x0B;") . ' ON CONFLICT DO NOTHING';
            }
            if (in_array($table, ['users','categories','dishes','allergens','dish_options','dish_addons','restaurant_tables','reservations','table_orders','events'], true) &&
                stripos($sql, 'RETURNING ') === false) {
                $sql = rtrim($sql, " \t\n\r\0\x0B;") . ' RETURNING id';
            }
        }

        $sql = preg_replace('/UTC_TIMESTAMP\s*\(\s*\)/i', "(CURRENT_TIMESTAMP AT TIME ZONE 'UTC')", $sql);
        $sql = preg_replace('/\bNOW\s*\(\s*\)/i', "(CURRENT_TIMESTAMP AT TIME ZONE 'UTC')", $sql);
        $sql = preg_replace('/\bCURDATE\s*\(\s*\)/i', 'CURRENT_DATE', $sql);
        $sql = preg_replace_callback('/DATE_(SUB|ADD)\s*\(\s*\(CURRENT_TIMESTAMP AT TIME ZONE \'UTC\'\)\s*,\s*INTERVAL\s+(\d+)\s+(MINUTE|HOUR|DAY)\s*\)/i', static function (array $match): string {
            $operator = strtoupper($match[1]) === 'SUB' ? '-' : '+';
            return "((CURRENT_TIMESTAMP AT TIME ZONE 'UTC') " . $operator . " INTERVAL '" . $match[2] . ' ' . strtolower($match[3]) . "')";
        }, $sql);
        $sql = preg_replace_callback('/DATE_SUB\s*\(\s*CURRENT_DATE\s*,\s*INTERVAL\s+(\d+)\s+(MINUTE|HOUR|DAY)\s*\)/i', static fn(array $match): string => "(CURRENT_DATE - INTERVAL '" . $match[1] . ' ' . strtolower($match[2]) . "')", $sql);

        return $sql;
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
        $this->connection->rememberInsertId($this->statement, $this->statement->queryString);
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
