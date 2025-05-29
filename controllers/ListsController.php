<?php

namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use models\Genre;
use models\User;

#[Authorize('User')]
class ListsController extends Controller
{
    public function watchlistAction(int $year = null, string $genre = null, string $title = null): array
    {
        $user_id = User::GetCurrentUserId();
        if (!$user_id)
            $this->redirect('/');

        if (empty($title)) {
            $title = null;
        }

        $films = User::GetUserWatchlist($user_id, $year, $genre, $title);
        $genres = Genre::GetAll();
        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);

        return $this->view(params: [
            'films' => $films,
            'genres' => $genres,
            'get' => $get
        ]);
    }
}
