<?php

namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use classes\Core;
use models\Film;

#[Authorize('Admin')]
class AdminController extends Controller
{
    public function indexAction(): array
    {
        return $this->view();
    }

    public function filmListAction(string $title = null): array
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

    public function filmAddAction(): array {
        return $this->view();
    }

    public function filmAddAsyncAction(): array {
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

    public function filmUpdateAction(int $id): array
    {
        $film = Film::findById($id);
        if (empty($film)) {
            Core::getInstance()->error(404);
        }

        return $this->view(params: ['film' => $film]);
    }

    public function filmUpdateAsyncAction(int $filmId): array
    {
        $isSuccess = false;
        $errors = [];
        if ($this->isPost) {
            $filmData = $this->post->getAll();
            $filmData['posterInfo'] = $_FILES['poster'];
            $errors = Film::UpdateFilm($filmId, $filmData);

            if (empty($errors)) {
                $isSuccess = true;
            }
        }

        return ['isSuccess' => $isSuccess, 'errors' => $errors];
    }

    public function deletePosterAction(int $filmId): array {
        $isSuccess = Film::DeletePoster($filmId);
        return ['isSuccess' => $isSuccess];
    }

    public function filmDeleteAction(int $id): array
    {
        $film = Film::findById($id);
        if (empty($film)) {
            Core::getInstance()->error(404);
        }

        if ($this->isPost) {
            Film::deleteById($id);
            $this->redirect('/admin/filmList');
        }

        return $this->view(params: ['film' => $film]);
    }
}