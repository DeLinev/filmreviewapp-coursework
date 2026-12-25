<?php

namespace classes;

class Session {
    public function set($name, $value): void
    {
        $_SESSION[$name] = $value;
    }

    public function setValues(array $values): void
    {
        foreach ($values as $name => $value) {
            $this->set($name, $value);
        }
    }

    public function remove($name)
    {
        unset($_SESSION[$name]);
    }

    public function get($name)
    {
        if (empty($_SESSION[$name])) {
            return null;
        }

        return $_SESSION[$name];
    }
}