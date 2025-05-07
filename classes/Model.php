<?php

namespace classes;

class Model {
    protected array $fieldsArray;
    protected string $primaryKey;
    protected string $tableName;

    public function __construct($primaryKey, $tableName)
    {
        $this->fieldsArray = [];
        $this->primaryKey = $primaryKey;
        $this->tableName = $tableName;
    }

    public function __set($name, $value)
    {
        $this->fieldsArray[$name] = $value;
    }

    public function __get($name) {
        return $this->fieldsArray[$name];
    }

    public function save(): void
    {
        if (isset($this->{$this->primaryKey})) {
            Core::getInstance()->DbContext->insert($this->tableName, $this->fieldsArray);
        }
        else {
            Core::getInstance()->DbContext->update($this->tableName, $this->fieldsArray, [
                $this->primaryKey => $this->{$this->primaryKey}
            ]);
        }
    }
}