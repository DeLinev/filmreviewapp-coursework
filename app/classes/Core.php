<?php
namespace classes;
use classes\attributes\Authorize;
use models\User;
use ReflectionClass;
use ReflectionMethod;

class Core
{
    public string $action;
    public string $module;
    private static ?self $instance = null;
    public Template $mainTemplate;
    public DbContext $DbContext;
    public Session $session;
    public ?Controller $controllerObject;

    private function __construct() {
        $this->mainTemplate = new Template(dirname(__DIR__) . '/layout/light/index.php');
        $host = Config::getInstance()->dbHost;
        $name = Config::getInstance()->dbName;
        $user = Config::getInstance()->dbUser;
        $password = Config::getInstance()->dbPass;
        $this->DbContext = new DbContext($host, $name, $user, $password);
        $this->session = new Session();
        $this->controllerObject = null;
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
        $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

        $route = "";
        if (key_exists('route', $_GET)) {
            $route = $_GET['route'];
        }

        $route_parts = explode('/', $route);
        if (strlen($route_parts[0]) == 0) {
            $route_parts[0] = 'users';
            $route_parts[1] = 'login';
        }
        else if (count($route_parts) == 1) {
            $route_parts[1] = 'index';
        }

        $this->module = $route_parts[0];
        $this->action = $route_parts[1];

        $class_name = 'controllers\\' . ucfirst($this->module) . 'Controller';

        if (!class_exists($class_name)) {
           $this->error(404);
        }

        $controller = new $class_name();
        $this->controllerObject = $controller;

        $method = $this->action . 'Action';
        if (!method_exists($controller, $method)) {
            $this->error(404);
        }

        $isSuccess = self::checkAuthorization($controller::class, $method);
        if (!$isSuccess) {
            header("Location: /");
            die;
        }

        $ref = new ReflectionMethod($controller, $method);
        $allowed = array_map(fn ($refParam) => $refParam->getName(), $ref->getParameters());
        $params = $_GET;
        $filtered = array_intersect_key($params, array_flip($allowed));
        $data = $controller->$method(...$filtered);

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }

        if (!empty($data))
            $this->mainTemplate->addParams($data);
    }

    public function done() {
        $this->mainTemplate->display();
    }

    public function error(int $code) {
        http_response_code($code);
        $templatePath = dirname(__DIR__) . '/layout/light/error.php';

        if (file_exists($templatePath)) {
            $template = new Template($templatePath);
            $template->addParam('code', $code);
            $template->display();
        } else {
            echo "<h1>Error {$code}</h1><p>The requested page could not be found.</p>";
        }
        exit;
    }

    public function checkAuthorization(string $class, string $method): bool
    {
        $isControllerAuth = false;
        $isMethodAuth = false;
        $userRoles = User::GetCurrentUserRoles();

        $reflectionClass = new ReflectionClass($class);
        $classAttributes = $reflectionClass->getAttributes(Authorize::class);
        if (count($classAttributes) === 0)
            $isControllerAuth = true;

        if (!$isControllerAuth) {
            foreach ($classAttributes as $attr) {
                $auth = $attr->newInstance();
                if (array_intersect($auth->roles, $userRoles)) {
                    $isControllerAuth = true;
                    break;
                }
            }
        }

        $classMethod = $reflectionClass->getMethod($method);
        $methodAttributes = $classMethod->getAttributes(Authorize::class);
        if (count($methodAttributes) === 0)
            $isMethodAuth = true;

        if (!$isMethodAuth) {
            foreach ($methodAttributes as $attr) {
                $auth = $attr->newInstance();
                if (array_intersect($auth->roles, $userRoles)) {
                    $isMethodAuth = true;
                    break;
                }
            }
        }

        return $isControllerAuth && $isMethodAuth;
    }
}
