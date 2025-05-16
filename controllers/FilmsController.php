<?php
namespace controllers;

use classes\Controller;
use classes\Core;
use models\Film;
use models\Genre;
use models\User;

class FilmsController extends Controller {
    public function indexAction(int $year = null, string $genre = null, string $title = null): array {
        if (empty($title)) {
            $title = null;
        }

        if (!$year && !$genre && !$title) {
            $films = Film::GetAll();
        } else {
            $films = Film::FilterFilms($year, $genre, $title);
        }

        $genres = Genre::GetAll();
        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);

        return $this->view(params: [
            'films' => $films,
            'genres' => $genres,
            'get' => $get
        ]);
    }

    public function detailsAction(int $id): array {
        if (!User::IsUserLoggedIn())
            $this->redirect("/users/login");

        $film = Film::findById($id);
        if (!$film)
            Core::getInstance()->error(404);

        $crew = Film::GetFilmCrew($id);
        $genres = Film::GetFilmGenres($id);

        $currentUserId = User::GetCurrentUserId();
        $reviews = Film::GetFilmReviews($id, $currentUserId);

        return $this->view(params: [
            'film' => $film,
            'crew' => $crew,
            'genres' => $genres,
            'reviews' => $reviews
        ]);
    }

    public function addAction(): array {
        return $this->view('views/films/index.php');
    }

    public function getReviewsAction(int $filmId): array
    {
        $currentUserId = User::GetCurrentUserId();
        if ($currentUserId) {
            return Film::GetFilmReviews($filmId, $currentUserId);
        }
        return [];
    }
}