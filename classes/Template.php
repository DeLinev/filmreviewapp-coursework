<?php
namespace classes;

class Template {
    protected array $params;
    protected string $template_filepath;
    protected readonly string $defaultTitle;

    public function __construct(string $filePath) {
        $this->defaultTitle = "Title";
        $this->params = ['Title' => $this->defaultTitle];
        $this->template_filepath = $filePath;
    }

    public function __set(string $name, string $value)
    {
        Core::getInstance()->mainTemplate->addParam($name, $value);
    }

    public function addParam(string $name, string $value): void {
        $this->params[$name] = $value;
    }

    public function addParams(array $params): void
    {
        $this->params = array_merge($this->params, $params);
    }

    public function getParams(): array
    {
        return $this->params;
    }

    public function getParam(string $name): string {
        return $this->params[$name] ?? '';
    }

    public function render(): string {
        extract($this->params);
        ob_start();
        include $this->template_filepath;
        $str = ob_get_contents();
        ob_end_clean();
        return $str;
    }

    public function display(): void {
        echo $this->render();
    }
}