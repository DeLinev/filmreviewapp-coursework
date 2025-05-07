<?php
namespace classes;

class Controller 
{
    public Template $template;

    function __construct() {
        $action = Core::getInstance()->action;
        $module = Core::getInstance()->module;
        $this->template = new Template("views/{$module}/{$action}.php");
    }

    public function view($title, ?array $params = null): array
    {
        if (!empty($params)) {
            $this->template->addParams($params);
        }

        return [
            'Title' => $title,
            'Content' => $this->template->render(),
        ];
    }
}