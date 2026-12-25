<?php
namespace classes;

class Controller
{
    public Template $template;
    public bool $isPost = false;
    public bool $isGet = false;
    public Post $post;
    public Get $get;
    public array $error_messages = [];

    function __construct() {
        $action = strtolower(Core::getInstance()->action);
        $module = Core::getInstance()->module;
        $this->template = new Template(dirname(__DIR__) . "/views/{$module}/{$action}.php");
        $this->post = new Post();
        $this->get = new Get();

        switch ($_SERVER['REQUEST_METHOD']) {
            case 'POST':
                $this->isPost = true;
                break;
            case 'GET':
                $this->isGet = true;
                break;
        }
    }

    public function view(?string $pathToView = null, ?array $params = null): array
    {
        if (!is_null($pathToView)) {
            $this->template->setTemplateFilepath($pathToView);
        }

        if (!empty($params)) {
            $this->template->addParams($params);
        }

        return [
            'Content' => $this->template->render(),
        ];
    }

    public function redirect($path): void
    {
        header("Location: {$path}");
        die;
    }

    public function addErrorMessage(?string $message = null): void
    {
        $this->error_messages[] = $message;
        $this->template->addParam('error_messages',
            implode('<br/>', $this->error_messages));
    }

    public function clearErrorMessage(): void {
        $this->error_messages = [];
        $this->template->addParam('error_messages', null);
    }

    public function IsModelStateValid(): bool {
        return count($this->error_messages) === 0;
    }
}
