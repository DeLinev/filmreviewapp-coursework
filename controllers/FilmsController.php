<?php
namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use classes\Core;
use models\Film;
use models\Genre;
use models\Review;
use models\User;

class FilmsController extends Controller {
    public function indexAction(int $year = null, string $genre = null, string $title = null, string $sortBy = null): array {
        if (empty($title)) {
            $title = null;
        }

        if (!$year && !$genre && !$title && !$sortBy) {
            $films = Film::GetAll();
        } else {
            $films = Film::FilterFilms($year, $genre, $title, $sortBy);
        }

        $genres = Genre::GetAll();
        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);

        return $this->view(params: [
            'films' => $films,
            'genres' => $genres,
            'get' => $get
        ]);
    }

    #[Authorize('User')]
    public function detailsAction(int $id): array {

        $film = Film::findById($id);
        if (!$film)
            Core::getInstance()->error(404);

        $crew = Film::GetFilmCrew($id);
        $genres = Film::GetFilmGenres($id);

        return $this->view(params: [
            'film' => $film,
            'crew' => $crew,
            'genres' => $genres
        ]);
    }

    public function addAction(): array {
        return $this->view('views/films/index.php');
    }

    public function addToWatchlistAction(int $filmId): array
    {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            http_response_code(403);
            return ['error' => 'You must be logged in to add a watchlist'];
        }

        $result = Film::AddToWatchlist($filmId, $currentUserId);

        if ($result['isSuccess'])
            return ['isSuccess' => true];
        else
            return ['isSuccess' => false, 'error' => $result['error']];
    }

    public function removeFromWatchlistAction(int $filmId): array
    {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            http_response_code(403);
            return ['error' => 'You must be logged in to add a watchlist'];
        }

        $result = Film::RemoveFromWatchlist($filmId, $currentUserId);

        if ($result['isSuccess'])
            return ['isSuccess' => true];
        else
            return ['isSuccess' => false, 'error' => $result['error']];
    }

    public function isInWatchlistAction(int $filmId): array {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            http_response_code(403);
            return ['error' => 'You must be logged in to see if the movie in a watchlist'];
        }

        $result = Film::IsInWatchList($filmId, $currentUserId);

        if ($result['isSuccess'])
            return ['isInWatchlist' => $result['isInWatchlist']];
        else
            return ['isInWatchlist' => false, 'error' => $result['error']];
    }

    public function getReviewsAction(int $filmId): array
    {
        $currentUserId = User::GetCurrentUserId();
        if ($currentUserId) {
            $reviews = Film::GetFilmReviews($filmId, $currentUserId);

            return array_values(array_filter($reviews, fn ($review) => $review['UserID'] !== $currentUserId ));
        }
        return [];
    }

    public function getCurrentUserReviewAction(int $filmId): array
    {
        $currentUserId = User::GetCurrentUserId();
        if ($currentUserId) {
            $currentUserReview = Film::GetCurrentUserReview($filmId, $currentUserId);

            if (empty($currentUserReview)) {
                return [];
            }
            else {
                return $currentUserReview[0];
            }
        }
        return [];
    }

    public function likeReviewAction(int $reviewId): array {
        $isSuccess = Review::LikeReview($reviewId);
        return ['isSuccess' => $isSuccess];
    }

    public function unlikeReviewAction(int $reviewId): array
    {
        $isSuccess = Review::UnLikeReview($reviewId);
        return ['isSuccess' => $isSuccess];
    }

    public function addReviewAction(): array {
        try {
            $input = json_decode(file_get_contents("php://input"), true);

            if (!$input || !isset($input['rating'], $input['reviewText'], $input['filmId'])) {
                http_response_code(400);
                return ['error' => 'Invalid data'];
            }

            if ($input['rating'] < 1 || $input['rating'] > 10) {
                http_response_code(400);
                return ['error' => 'Invalid rating'];
            }

            if (strlen($input['reviewText']) > 300) {
                http_response_code(400);
                return ['error' => 'Review text is too long'];
            }

            $reviewId = Review::AddReview($input['filmId'], $input['rating'], $input['reviewText']);
            $userData = User::GetCurrentUser();
            $updatedRating = Film::GetRating($input['filmId']);

            if ($reviewId) {
                return [
                    'success' => 'Review added',
                    'reviewId' => $reviewId,
                    'userData' => $userData,
                    'updatedRating' => $updatedRating
                ];
            } else {
                http_response_code(400);
                return ['error' => 'Something went wrong. Most likely, you already have reviewed this movie'];
            }
        } catch (\Exception $e) {
            http_response_code(400);
            return ['error' => $e->getMessage()];
        }
    }

    public function updateReviewAction(): array {
        $input = json_decode(file_get_contents("php://input"), true);

        if (!$input || !isset($input['rating'], $input['reviewText'], $input['reviewId'], $input['filmId'])) {
            http_response_code(400);
            return ['error' => 'Invalid data'];
        }

        if ($input['rating'] < 1 || $input['rating'] > 10) {
            http_response_code(400);
            return ['error' => 'Invalid rating'];
        }

        $response = Review::UpdateReview($input['reviewId'], $input['rating'], $input['reviewText']);
        $userData = User::GetCurrentUser();
        $updatedRating = Film::GetRating($input['filmId']);

        if ($response['isSuccess']) {
            return [
                'success' => 'Review updated',
                'reviewId' => $input['reviewId'],
                'userData' => $userData,
                'updatedRating' => $updatedRating
            ];
        }
        else {
            http_response_code(400);
            return [
                'error' => 'Something went wrong.',
                'description' => $response
            ];
        }
    }
}