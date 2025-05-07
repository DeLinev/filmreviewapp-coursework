<?php
namespace classes;
use ReflectionMethod;

class Core
{
    public string $action;
    public string $module;
    private static $instance = null;
    protected Template $mainTemplate;

    private function __construct() {
        $this->mainTemplate = new Template("layout/light/index.php");
    }

    public static function getInstance() {
        if(!isset(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function init() {
        session_start();
    }

    public function run() {
        $route = $_GET['route'];
        $route_parts = explode('/', $route);
        $this->module = $route_parts[0];
        $this->action = $route_parts[1];
        $class_name = 'controllers\\' . ucfirst($this->module) . 'Controller';

        if (!class_exists($class_name)) {
           $this->error(404);
        }

        $controller = new $class_name();

        $method = $this->action . 'Action';
        if (!method_exists($controller, $method)) {
            $this->error(404);
        }

        $ref = new ReflectionMethod($controller, $method);
        $allowed = array_map(fn ($refParam) => $refParam->getName(), $ref->getParameters());
        $params = $_GET;
        $filtered = array_intersect_key($params, array_flip($allowed));
        $data = $controller->$method(...$filtered);
        $this->mainTemplate->addParams($data);
    }

    public function done() {
        $this->mainTemplate->display();
    }

    public function error(int $code) {
        http_response_code($code);
        die;
    }
}