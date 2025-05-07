<?php

namespace controllers;

use classes\Template;
use classes\Controller;

class NewsController extends Controller {
    public function addAction(string $param = "default value") {

        return $this->view("Додавання новини", [
            'param' => $param
        ]);
    }

    public function listAction() {
        return $this->view("Список новин");
    }

    public function deleteAction() {
        return $this->view("Видалення новини");
    }
}