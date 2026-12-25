<?php

namespace classes;

use PDO;

class DbContext {
    public $pdo;

    public function __construct(string $host, string $dbName, string $user, string $password)
    {
        $this->pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $user, $password,
        [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);
    }

    public function select($table, $fields, $where = null)
    {
        $fields_str = $this->getFieldsStr($fields);
        $where_str = $this->getWhereStr($where);

        $sql = "SELECT {$fields_str} FROM {$table} {$where_str}";
        $stmt = $this->pdo->prepare($sql);
        if ($where) {
            foreach ($where as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function insert($table, $row_to_insert) {
        $fields_list = implode(", ", array_keys($row_to_insert));
        $params_array = [];
        foreach ($row_to_insert as $key => $value) {
            $params_array[] = ":$key";
        }
        $params_list = implode(", ", $params_array);
        $sql = "INSERT INTO {$table} ($fields_list) VALUES ({$params_list})";

        $stmt = $this->pdo->prepare($sql);
        foreach ($row_to_insert as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function delete($table, $where)
    {
        $where_str = $this->getWhereStr($where);
        $sql = "DELETE FROM {$table} {$where_str}";

        $stmt = $this->pdo->prepare($sql);
        foreach ($where as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function update($table, $row_to_update, $where) {
        $where_str = $this->getWhereStr($where);
        $set_array = [];
        foreach ($row_to_update as $key => $value) {
            $set_array[] = "{$key} = :{$key}";
        }
        $set_str = implode(", ", $set_array);

        $sql = "UPDATE {$table} SET {$set_str} {$where_str}";
        $stmt = $this->pdo->prepare($sql);
        foreach ($row_to_update as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        foreach ($where as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function call(string $procedure, array $params = [])
    {
        $placeholders = implode(', ', array_map(fn($k) => ":$k", array_keys($params)));
        $sql = "CALL {$procedure}($placeholders)";
        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) {
            if (is_null($value)) {
                $stmt->bindValue(":$key", null, \PDO::PARAM_NULL);
            } else {
                $stmt->bindValue(":$key", $value);
            }
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }


    private function getFieldsStr($fields): string {
        if (is_array($fields))
            return implode(', ', $fields);
        else
            if (is_string($fields))
                return $fields;
            else
                return '*';
    }

    private function getWhereStr($where): string {
        if (is_array($where)) {
            $where_str = "WHERE ";
            $where_fields = array_keys($where);
            $parts = [];
            foreach ($where_fields as $field) {
                $parts[] = "{$field} = :$field";
            }
            $where_str .= implode(' AND ', $parts);
        }
        else
            if (is_string($where))
                $where_str = $where;
            else
                $where_str = '';

        return $where_str;
    }

    public function getLastInsertedId(): int
    {
        return $this->pdo->lastInsertId();
    }
}
