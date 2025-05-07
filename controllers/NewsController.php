<?php

namespace controllers;

use classes\Controller;

class NewsController extends Controller {
    public function addAction(string $param = "default value") {

        return $this->view([
            'param' => $param
        ]);
    }

    public function listAction() {
        return $this->view();
    }

    public function deleteAction() {
        return $this->view();
    }
}