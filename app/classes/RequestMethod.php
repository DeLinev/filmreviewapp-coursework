<?php

namespace classes;

class RequestMethod
{
    private array $array;

    public function __construct($array) {
        $this->array = $array;
    }

    public function __get($name)
    {
        if (isset($this->array[$name]))
            return $this->array[$name];
        return null;
    }

    public function getAll(): array
    {
        return $this->array;
    }
}