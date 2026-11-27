<?php

class Model extends Conexion
{
    protected $table;
    protected $primaryKey = 'id';

    protected $select = '*';
    protected $joins = [];
    protected $whereBuilder = [];
    protected $groupBy = [];
    protected $havingBuilder = [];
    protected $orderBy = [];
    protected $limit = null;
    protected $offset = null;
    protected $bindings = [];
    private $bindingNumber = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function all()
    {
        $sql = 'SELECT * FROM ' . $this->identifier($this->table);
        return $this->executeSql($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $sql = 'SELECT * FROM ' . $this->identifier($this->table)
             . ' WHERE ' . $this->identifier($this->primaryKey) . ' = :id';
        return $this->executeSql($sql, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        if (empty($data)) {
            throw new InvalidArgumentException('No hay datos para insertar.');
        }

        $columns = [];
        $placeholders = [];
        $bindings = [];
        foreach ($data as $column => $value) {
            $columns[] = $this->identifier($column);
            $placeholder = ':i' . count($bindings);
            $placeholders[] = $placeholder;
            $bindings[$placeholder] = $value;
        }

        $sql = 'INSERT INTO ' . $this->identifier($this->table)
             . ' (' . implode(', ', $columns) . ') VALUES ('
             . implode(', ', $placeholders) . ')';
        $this->executeSql($sql, $bindings);
        return $this->connect()->lastInsertId();
    }

    public function update($id, $data)
    {
        if (empty($data)) {
            throw new InvalidArgumentException('No hay datos para actualizar.');
        }

        $set = [];
        $bindings = [':pk' => $id];
        $number = 0;
        foreach ($data as $column => $value) {
            $placeholder = ':u' . $number++;
            $set[] = $this->identifier($column) . ' = ' . $placeholder;
            $bindings[$placeholder] = $value;
        }

        $sql = 'UPDATE ' . $this->identifier($this->table)
             . ' SET ' . implode(', ', $set)
             . ' WHERE ' . $this->identifier($this->primaryKey) . ' = :pk';
        $this->executeSql($sql, $bindings);
        return true;
    }

    public function delete($id)
    {
        $sql = 'DELETE FROM ' . $this->identifier($this->table)
             . ' WHERE ' . $this->identifier($this->primaryKey) . ' = :id';
        $this->executeSql($sql, [':id' => $id]);
        return true;
    }

    public function select($fields)
    {
        $this->select = is_array($fields) ? implode(', ', $fields) : $fields;
        return $this;
    }

    public function join($table, $left, $right, $type = 'INNER')
    {
        $type = strtoupper($type);
        if (!in_array($type, ['INNER', 'LEFT', 'RIGHT'], true)) {
            throw new InvalidArgumentException('Tipo de JOIN no válido.');
        }
        $this->joins[] = $type . ' JOIN ' . $this->tableReference($table)
            . ' ON ' . $this->identifier($left) . ' = ' . $this->identifier($right);
        return $this;
    }

    public function leftJoin($table, $left, $right)
    {
        return $this->join($table, $left, $right, 'LEFT');
    }

    public function rightJoin($table, $left, $right)
    {
        return $this->join($table, $left, $right, 'RIGHT');
    }

    public function where($column, $operator = null, $value = null)
    {
        // Compatible con la guía: where(['estado = 1']).
        if (is_array($column)) {
            foreach ($column as $condition) {
                $this->whereRaw($condition);
            }
            return $this;
        }

        $operator = strtoupper((string) $operator);
        if (!in_array($operator, ['=', '!=', '<>', '<', '<=', '>', '>=', 'LIKE', 'NOT LIKE'], true)) {
            throw new InvalidArgumentException('Operador WHERE no válido.');
        }
        $placeholder = ':w' . $this->bindingNumber++;
        $this->whereBuilder[] = $this->identifier($column) . ' ' . $operator . ' ' . $placeholder;
        $this->bindings[$placeholder] = $value;
        return $this;
    }

    public function whereRaw($condition, $bindings = [])
    {
        $this->whereBuilder[] = $condition;
        foreach ($bindings as $name => $value) {
            $placeholder = ':' . ltrim((string) $name, ':');
            if (array_key_exists($placeholder, $this->bindings)) {
                throw new InvalidArgumentException('Parámetro repetido: ' . $placeholder);
            }
            $this->bindings[$placeholder] = $value;
        }
        return $this;
    }

    public function whereIn($column, $values)
    {
        if (empty($values)) {
            $this->whereBuilder[] = '1 = 0';
            return $this;
        }
        $placeholders = [];
        foreach ($values as $value) {
            $placeholder = ':w' . $this->bindingNumber++;
            $placeholders[] = $placeholder;
            $this->bindings[$placeholder] = $value;
        }
        $this->whereBuilder[] = $this->identifier($column)
            . ' IN (' . implode(', ', $placeholders) . ')';
        return $this;
    }

    public function groupBy($fields)
    {
        $fields = is_array($fields) ? $fields : explode(',', $fields);
        foreach ($fields as $field) {
            $this->groupBy[] = $this->identifier(trim($field));
        }
        return $this;
    }

    public function having($column, $operator, $value)
    {
        $operator = strtoupper($operator);
        if (!in_array($operator, ['=', '!=', '<>', '<', '<=', '>', '>='], true)) {
            throw new InvalidArgumentException('Operador HAVING no válido.');
        }
        $placeholder = ':h' . $this->bindingNumber++;
        $this->havingBuilder[] = $this->identifier($column) . ' ' . $operator . ' ' . $placeholder;
        $this->bindings[$placeholder] = $value;
        return $this;
    }

    public function orderBy($field, $direction = 'ASC')
    {
        $direction = strtoupper($direction);
        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            throw new InvalidArgumentException('Dirección ORDER BY no válida.');
        }
        $this->orderBy[] = $this->identifier($field) . ' ' . $direction;
        return $this;
    }

    public function limit($number)
    {
        if (!is_numeric($number) || (int) $number < 0) {
            throw new InvalidArgumentException('LIMIT debe ser un entero no negativo.');
        }
        $this->limit = (int) $number;
        return $this;
    }

    public function offset($number)
    {
        if (!is_numeric($number) || (int) $number < 0) {
            throw new InvalidArgumentException('OFFSET debe ser un entero no negativo.');
        }
        $this->offset = (int) $number;
        return $this;
    }

    public function get()
    {
        try {
            return $this->executeSql($this->buildSelect(), $this->bindings)
                ->fetchAll(PDO::FETCH_ASSOC);
        } finally {
            $this->resetQuery();
        }
    }

    public function first()
    {
        $this->limit(1);
        $rows = $this->get();
        return $rows[0] ?? null;
    }

    public function count()
    {
        try {
            $sql = 'SELECT COUNT(*) FROM (' . $this->buildSelect() . ') AS counted_rows';
            return (int) $this->executeSql($sql, $this->bindings)->fetchColumn();
        } finally {
            $this->resetQuery();
        }
    }

    public function resetQuery()
    {
        $this->select = '*';
        $this->joins = [];
        $this->whereBuilder = [];
        $this->groupBy = [];
        $this->havingBuilder = [];
        $this->orderBy = [];
        $this->limit = null;
        $this->offset = null;
        $this->bindings = [];
        $this->bindingNumber = 0;
    }

    private function buildSelect()
    {
        $sql = 'SELECT ' . $this->select . ' FROM ' . $this->identifier($this->table);
        if ($this->joins) {
            $sql .= ' ' . implode(' ', $this->joins);
        }
        if ($this->whereBuilder) {
            $sql .= ' WHERE ' . implode(' AND ', $this->whereBuilder);
        }
        if ($this->groupBy) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupBy);
        }
        if ($this->havingBuilder) {
            $sql .= ' HAVING ' . implode(' AND ', $this->havingBuilder);
        }
        if ($this->orderBy) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orderBy);
        }
        if ($this->limit !== null) {
            $sql .= ' LIMIT ' . $this->limit;
        }
        if ($this->offset !== null) {
            if ($this->limit === null) {
                throw new LogicException('Usa limit() antes de offset().');
            }
            $sql .= ' OFFSET ' . $this->offset;
        }
        return $sql;
    }

    private function executeSql($sql, $bindings = [])
    {
        $stmt = $this->connect()->prepare($sql);
        foreach ($bindings as $placeholder => $value) {
            $type = is_int($value) ? PDO::PARAM_INT
                : (is_bool($value) ? PDO::PARAM_BOOL
                : (is_null($value) ? PDO::PARAM_NULL : PDO::PARAM_STR));
            $stmt->bindValue($placeholder, $value, $type);
        }
        $stmt->execute();
        return $stmt;
    }

    private function identifier($name)
    {
        if (!is_string($name) || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*(?:\.[a-zA-Z_][a-zA-Z0-9_]*)?$/', $name)) {
            throw new InvalidArgumentException('Identificador SQL no válido.');
        }
        return $name;
    }

    private function tableReference($table)
    {
        if (!is_string($table) || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*(?:\s+(?:AS\s+)?[a-zA-Z_][a-zA-Z0-9_]*)?$/i', $table)) {
            throw new InvalidArgumentException('Tabla JOIN no válida.');
        }
        return $table;
    }
}
