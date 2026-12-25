<?php

namespace classes;

class Config {
    protected $params;
    protected static $instance;

    public function __construct()
    {
        /** @var array $Config */
        $dir = dirname(__DIR__, 2) . '/config';
        $config_files = scandir($dir);

        foreach ($config_files as $config_file) {
            if (str_ends_with($config_file, '.php')) {
                $path = $dir . '/' . $config_file;
                include $path;
            }
        }

        $this->params = [];
        foreach ($Config as $config) {
            foreach ($config as $key => $value) {
                $this->$key = $value;
            }
        }

    }

    public function __set($name, $value)
    {
        $this->params[$name] = $value;
    }

    public function __get($name)
    {
        return $this->params[$name] ?? null;
    }

    public static function getInstance() {
        if (empty(self::$instance))
            self::$instance = new Config();
        return self::$instance;
    }
}
