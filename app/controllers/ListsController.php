<?php

namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use models\Genre;
use models\User;

#[Authorize('User')]
class ListsController extends Controller
{
    public function watchlistAction(
        int $year = null,
        string $genre = null,
        string $title = null,
        int $page = 1,
        int $perPage = 5
    ) : array {
        $userId = User::GetCurrentUserId();

        if (empty($title)) {
            $title = null;
        }

        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $paginationData = User::GetPaginatedUserWatchlist($userId, $year, $genre, $title, $page, $perPage);
        $genres = Genre::GetAll();

        return $this->view(params: [
            'films' => $paginationData['films'],
            'genres' => $genres,
            'pagination' => $paginationData['pagination']
        ]);
    }
}
