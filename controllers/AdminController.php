<?php

namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use classes\Core;
use models\Film;
use models\Genre;
use models\Person;
use models\Role;

#[Authorize('Admin')]
class AdminController extends Controller
{
    public function indexAction(): array
    {
        return $this->view();
    }

    public function filmListAction(
        string $title = null,
        int $page = 1,
        int $perPage = 10
    ): array {

        if (empty($title)) {
            $title = null;
        }

        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $paginationData = Film::GetPaginatedFilms(title: $title, page: $page, perPage: $perPage);

        return $this->view(params: [
            'films' => $paginationData['films'],
            'pagination' => $paginationData['pagination']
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

    public function filmDetailsAction(int $id): array
    {
        $film = Film::findById($id);
        if (!$film)
            Core::getInstance()->error(404);

        $crew = Film::GetFilmCrew($id);
        $genres = Film::GetFilmGenres($id);
        $allGenres = Genre::GetAll();
        $allCrewMembers = Person::GetAll();
        $allRoles = Role::GetAll();

        return $this->view(params: [
            'film' => $film,
            'crew' => $crew,
            'genres' => $genres,
            'allGenres' => $allGenres,
            'allCrewMembers' => $allCrewMembers,
            'allRoles' => $allRoles
        ]);
    }

    public function addCrewmemToFilmAction(): array
    {
        if ($this->isPost) {
            $input = json_decode(file_get_contents("php://input"), true);

            if (!$input || !isset($input['filmId'], $input['personId'], $input['roleId'])) {
                http_response_code(400);
                return ['error' => 'Invalid data'];
            }

            $response = Film::AddCrewmemToFilm($input['filmId'], $input['personId'], $input['roleId']);

            if (empty($response)) {
                return ['isSuccess' => true];
            }
            else {
                return ['isSuccess' => false, 'errors' => $response];
            }
        }

        return ['error' => 'Method must be POST'];
    }

    public function removeCrewmemFromFilmAction(): array
    {
        if ($this->isPost) {
            $input = json_decode(file_get_contents("php://input"), true);

            if (!$input || !isset($input['filmId'], $input['personId'], $input['roleId'])) {
                http_response_code(400);
                return ['error' => 'Invalid data'];
            }

            $response = Film::RemoveCrewmemFromFilm($input['filmId'], $input['personId'], $input['roleId']);

            if (empty($response))
                return ['isSuccess' => true];
            else {
                return ['isSuccess' => false, 'errors' => $response];
            }
        }

        return ['error' => 'Method must be POST'];
    }

    public function addGenreToFilmAction(): array
    {
        if ($this->isPost) {
            $input = json_decode(file_get_contents("php://input"), true);

            if (!$input || !isset($input['filmId'], $input['genreId'])) {
                http_response_code(400);
                return ['error' => 'Invalid data'];
            }

            $response = Film::AddGenreToFilm($input['filmId'], $input['genreId']);

            if (empty($response))
                return ['isSuccess' => true];
            else {
                return ['isSuccess' => false, 'errors' => $response];
            }
        }

        return ['error' => 'Method must be POST'];
    }

    public function removeGenreFromFilmAction(): array
    {
        if ($this->isPost) {
            $input = json_decode(file_get_contents("php://input"), true);

            if (!$input || !isset($input['filmId'], $input['genreId'])) {
                http_response_code(400);
                return ['error' => 'Invalid data'];
            }

            $response = Film::RemoveGenreFromFilm($input['filmId'], $input['genreId']);

            if (empty($response))
                return ['isSuccess' => true];
            else {
                return ['isSuccess' => false, 'errors' => $response];
            }
        }

        return ['error' => 'Method must be POST'];
    }

//    public function personListAction(string $name = null): array
//    {
//        if (empty($name))
//            $people = Person::GetAll();
//        else
//            $people = Person::FilterCast($name);
//
//        return $this->view(params: ['people' => $people]);
//    }

    public function personListAction(
        string $name = null,
        int $page = 1,
        int $perPage = 10
    ): array {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $paginationData = Person::GetPaginatedCast($name, $page, $perPage);

        return $this->view(params: [
            'people' => $paginationData['people'],
            'pagination' => $paginationData['pagination']
        ]);
    }

    public function personAddAction(): array
    {
        return $this->view();
    }

    public function personAddAsyncAction(): array {
        $isSuccess = false;
        $errors = [];
        if ($this->isPost) {
            $personData = $this->post->getAll();
            $personData['posterInfo'] = $_FILES['poster'];
            $errors = Person::AddPerson($personData);

            if (empty($errors)) {
                $isSuccess = true;
            }
        }

        return ['isSuccess' => $isSuccess, 'errors' => $errors];
    }

    public function personUpdateAction(int $id): array
    {
        $person = Person::findById($id);
        if (!$person)
            Core::getInstance()->error(404);

        return $this->view(params: ['person' => $person]);
    }

    public function personUpdateAsyncAction(int $personId): array {
        $isSuccess = false;
        $errors = [];
        if ($this->isPost) {
            $personData = $this->post->getAll();
            $personData['posterInfo'] = $_FILES['poster'];
            $errors = Person::UpdatePerson($personId, $personData);

            if (empty($errors)) {
                $isSuccess = true;
            }
        }

        return ['isSuccess' => $isSuccess, 'errors' => $errors];
    }

    public function deletePersonPosterAction(int $personId): array
    {
        $isSuccess = Person::DeletePersonProfilePicture($personId);
        return ['isSuccess' => $isSuccess];
    }

    public function personDetailsAction(int $id): array
    {
        $person = Person::findById($id);
        if (!$person)
            Core::getInstance()->error(404);

        return $this->view(params: ['person' => $person]);
    }

    public function personDeleteAction(int $id): array
    {
        $person = Person::findById($id);
        if (!$person)
            Core::getInstance()->error(404);

        if ($this->isPost) {
            Person::deleteById($id);
            $this->redirect('/admin/personList');
        }

        return $this->view(params: ['person' => $person]);
    }

    public function genreListAction(string $genreName = null): array
    {
        if (empty($genreName))
            $genres = Genre::GetAll();
        else
            $genres = Genre::FilterGenres($genreName);

        return $this->view(params: ['genres' => $genres]);
    }

    public function genreAddAction(): array
    {
        return $this->view();
    }

    public function genreAddAsyncAction(): array
    {
        $isSuccess = false;
        $errors = [];
        if ($this->isPost) {
            $personData = $this->post->getAll();
            $errors = Genre::AddGenre($personData);

            if (empty($errors)) {
                $isSuccess = true;
            }
        }

        return ['isSuccess' => $isSuccess, 'errors' => $errors];
    }

    public function genreUpdateAction(int $id): array
    {
        $genre = Genre::findById($id);
        if (!$genre)
            Core::getInstance()->error(404);

        return $this->view(params: ['genre' => $genre]);
    }

    public function genreUpdateAsyncAction(int $genreId): array
    {
        $isSuccess = false;
        $errors = [];
        if ($this->isPost) {
            $genreData = $this->post->getAll();
            $errors = Genre::UpdateGenre($genreId, $genreData);

            if (empty($errors)) {
                $isSuccess = true;
            }
        }

        return ['isSuccess' => $isSuccess, 'errors' => $errors];
    }

    public function genreDetailsAction(int $id): array
    {
        $genre = Genre::findById($id);
        if (!$genre)
            Core::getInstance()->error(404);

        return $this->view(params: ['genre' => $genre]);
    }

    public function genreDeleteAction(int $id): array
    {
        $genre = Genre::findById($id);
        if (!$genre)
            Core::getInstance()->error(404);

        if ($this->isPost) {
            Genre::deleteById($id);
            $this->redirect('/admin/genreList');
        }

        return $this->view(params: ['genre' => $genre]);
    }
}