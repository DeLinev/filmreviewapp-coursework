<?php

namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use models\Film;

#[Authorize('Admin')]
class AdminController extends Controller
{
    public function indexAction()
    {
        return $this->view();
    }

    public function filmListAction(string $title = null)
    {
        if (empty($title))
            $films = Film::GetAll();
        else
            $films = Film::FilterFilms(title: $title);

        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);

        return $this->view(params: [
            'films' => $films,
            'get' => $get
        ]);
    }

    public function filmAddAction() {
        $isSuccess = false;
        if ($this->isPost) {
            $filmData = $this->post->getAll();
            $filmData['posterInfo'] = $_FILES['poster'];
            $errors = Film::AddFilm($filmData);

            foreach ($errors as $error) {
                $this->addErrorMessage($error);
            }

            if (empty($errors)) {
                $isSuccess = true;
            }
        }


        return $this->view(params: ['isSuccess' => $isSuccess]);
    }

    public function filmAddAsyncAction() {
        $isSuccess = false;
        $errors = [];
        if ($this->isPost) {
            $filmData = $this->post->getAll();
            $filmData['posterInfo'] = $_FILES['poster'];
            $errors = Film::AddFilm($filmData);

            if (empty($errors)) {
                $isSuccess = true;
            }
        }

        return ['isSuccess' => $isSuccess, 'errors' => $errors];
    }
}