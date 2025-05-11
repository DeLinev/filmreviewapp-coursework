<?php

namespace classes;

class Model {
    protected array $fieldsArray;
    protected static string $primaryKey = 'id';
    protected static string $tableName = '';

    public function __construct()
    {
        $this->fieldsArray = [];
    }

    public function __set($name, $value)
    {
        $this->fieldsArray[$name] = $value;
    }

    public function __get($name) {
        return $this->fieldsArray[$name];
    }

    public static function GetAll(): ?array {
        $arr = Core::getInstance()->DbContext->select(static::$tableName, '*');
        return $arr;
    }

    public static function findById(int $id): ?array
    {
        $arr =  Core::getInstance()->DbContext->select(static::$tableName, '*',
            [static::$primaryKey => $id]);

        if (count($arr) > 0) {
            return $arr[0];
        }
        return null;
    }

    public static function findByCondition(array $condition): ?array {
        $arr =  Core::getInstance()->DbContext->select(static::$tableName, '*', $condition);
        if (count($arr) > 0) {
            return $arr;
        }
        return null;
    }

    public static function deleteById(int $id): void {
        Core::getInstance()->DbContext->delete(static::$tableName, [
            static::$primaryKey => $id
        ]);
    }

    public static function deleteByCond($conditionAssoc) {
        Core::getInstance()->DbContext->delete(static::$tableName, $conditionAssoc);
    }

    public function save(): void
    {
        $is_insert = false;
        if (!isset($this->{static::$primaryKey}))
            $is_insert = true;
        else {
            $value = $this->{static::$primaryKey};
            if (empty($value))
                $is_insert = true;
        }

        if ($is_insert) {
            Core::getInstance()->DbContext->insert(static::$tableName, $this->fieldsArray);
        }
        else {
            Core::getInstance()->DbContext->update(static::$tableName, $this->fieldsArray, [
                static::$primaryKey => $this->{static::$primaryKey}
            ]);
        }
    }
}