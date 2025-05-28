<?php

namespace controllers;

use classes\Controller;
use models\People;

class CastController extends Controller {
    public function indexAction(string $name = null): array
    {
        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);
        $people = People::FilterCast($name);

        return $this->view(params: [
            'get' => $get,
            'people' => $people,
        ]);
    }
}