<?php

namespace models;

use classes\Model;
use classes\Core;
use DateTime;
use Exception;

/**
 * @property int FilmID
 * @property string Title
 * @property string ReleaseDate
 * @property int Runtime
 * @property string Plot
 * @property string Poster
 * @property float AverageRating
 * @property int TotalRatings
 * @property string AddedDate
 */
class Film extends Model {
    public static string $primaryKey = 'FilmID';
    public static string $tableName = "films";

    public static function FilterFilms(int $year = null, string $genre = null, string $title = null, string $sortBy = null) : array
    {
        if (empty($sortBy)) {
            return Core::getInstance()->DbContext->call("FilterFilms", [
                'year' => $year,
                'genre' => $genre,
                'title' => $title]);
        }
        else {
            $procedure = "FilterFilmsAndSortBy" . $sortBy;
            return Core::getInstance()->DbContext->call($procedure, [
                'year' => $year,
                'genre' => $genre,
                'title' => $title]);
        }
    }

    public static function FilterFilmsWithPagination(
        int $year = null,
        string $genre = null,
        string $title = null,
        string $sortBy = null,
        int $limit = 20,
        int $offset = 0
    ) : array {
        if (empty($sortBy)) {
            return Core::getInstance()->DbContext->call("FilterFilmsWithPagination", [
                'year' => $year,
                'genre' => $genre,
                'title' => $title,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } else {
            $procedure = "FilterFilmsAndSortBy" . $sortBy . "WithPagination";
            return Core::getInstance()->DbContext->call($procedure, [
                'year' => $year,
                'genre' => $genre,
                'title' => $title,
                'limit' => $limit,
                'offset' => $offset
            ]);
        }
    }

    public static function CountFilteredFilms(
        int $year = null,
        string $genre = null,
        string $title = null
    ) : int {
        $result = Core::getInstance()->DbContext->call("CountFilteredFilms", [
            'year' => $year,
            'genre' => $genre,
            'title' => $title
        ]);

        return $result[0]['total_count'] ?? 0;
    }

    public static function GetPaginatedFilms(
        int $year = null,
        string $genre = null,
        string $title = null,
        string $sortBy = null,
        int $page = 1,
        int $perPage = 20
    ) : array {
        $offset = ($page - 1) * $perPage;

        $films = self::FilterFilmsWithPagination($year, $genre, $title, $sortBy, $perPage, $offset);
        $totalCount = self::CountFilteredFilms($year, $genre, $title);
        $totalPages = ceil($totalCount / $perPage);

        return [
            'films' => $films,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total_count' => $totalCount,
                'total_pages' => $totalPages,
                'has_prev' => $page > 1,
                'has_next' => $page < $totalPages,
                'prev_page' => $page > 1 ? $page - 1 : null,
                'next_page' => $page < $totalPages ? $page + 1 : null
            ]
        ];
    }

    public static function GetFilmCrew(int $id): array
    {
        return Core::getInstance()->DbContext->call("GetFilmCrew", [
            'filmId' => $id
        ]);
    }

    public static function GetFilmGenres(int $id) : array {
        return Core::getInstance()->DbContext->call("GetFilmGenres", [
            'filmId' => $id
        ]);
    }

    public static function GetFilmReviews(int $filmId, int $currentUserId): array {
        return Core::getInstance()->DbContext->call("GetFilmReviews", [
            'filmId' => $filmId,
            'currentUserId' => $currentUserId
        ]);
    }

    public static function GetCurrentUserReview(int $filmId, int $currentUserId) : array
    {
        return Core::getInstance()->DbContext->call("GetUserReviewOnFilm", [
           'userId' => $currentUserId,
           'filmId' => $filmId
        ]);
    }

    public static function GetRating(int $filmId): float
    {
        $filmData = parent::findById($filmId);

        if (!$filmData) {
            throw new Exception("Film not found");
        }

        return $filmData["AverageRating"];
    }

    public static function AddToWatchlist(int $filmId, int $userId): array
    {
        try {
            Core::getInstance()->DbContext->insert("userwatchlist", [
                'UserID' => $userId,
                'FilmID' => $filmId
            ]);
            return ['isSuccess' => true];
        } catch (Exception $ex) {
            return ['isSuccess' => false, 'error' => $ex->getMessage()];
        }
    }

    public static function RemoveFromWatchlist(int $filmId, int $userId): array
    {
        try {
            Core::getInstance()->DbContext->delete("userwatchlist", [
                'UserID' => $userId,
                'FilmID' => $filmId
            ]);
            return ['isSuccess' => true];
        } catch (Exception $ex) {
            return ['isSuccess' => false, 'error' => $ex->getMessage()];
        }
    }

    public static function IsInWatchList(int $filmId, int $userId): array
    {
        try {
            $result = Core::getInstance()->DbContext->call("CheckFilmInWatchList", [
                'FilmID' => $filmId,
                'UserID' => $userId
            ]);
            return ['isSuccess' => true, 'isInWatchlist' => $result[0]['IsInWatchList']];
        } catch (Exception $ex) {
            return ['isSuccess' => false, 'error' => $ex->getMessage()];
        }
    }

    public static function AddFilm(array $filmData): array
    {
        $errors = self::validate($filmData);
        if (!empty($errors))
            return $errors;

        $newFilm = new Film();
        $newFilm->Title = $filmData['title'];
        $newFilm->ReleaseDate = $filmData['releaseDate'];
        $newFilm->Runtime = $filmData['runtime'];
        $newFilm->Plot = $filmData['plot'];

        try {
            $newFilm->save();
        } catch (Exception $ex) {
            return ['DbException' => $ex->getMessage()];
        }

        $filmId = Core::getInstance()->DbContext->getLastInsertedId();

        $posterName = $filmData['posterInfo']['name'];
        $posterError = $filmData['posterInfo']['error'];
        $tmpName = $filmData['posterInfo']['tmp_name'];

        if (!empty($posterName) && $posterError === UPLOAD_ERR_OK) {
            $posterName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $posterName);
            $fileInfo = pathinfo($posterName);
            $fileName = $fileInfo['filename'] . "_" . $filmId . "." . $fileInfo['extension'];

            $filmDir = "images/film_posters/";
            $destPath = $filmDir . $fileName;
            if (!move_uploaded_file($tmpName, $destPath)) {
                return [
                    'FileUploadException' => 'Error uploading file'
                ];
            }

            $newFilm->FilmID = $filmId;
            $newFilm->Poster = $fileName;
            try {
                $newFilm->save();
            } catch (Exception $ex) {
                return ['DbException' => $ex->getMessage()];
            }
        }

        return [];
    }

    public static function UpdateFilm($filmId, array $filmData): array
    {
        $errors = self::validate($filmData);
        if (!empty($errors))
            return $errors;

        $film = self::GetFilmById($filmId);
        if (!$film)
            return ['error' => 'Film not found'];

        $film->Title = $filmData['title'];
        $film->ReleaseDate = $filmData['releaseDate'];
        $film->Runtime = $filmData['runtime'];
        $film->Plot = $filmData['plot'];

        $posterName = $filmData['posterInfo']['name'];
        $posterError = $filmData['posterInfo']['error'];
        $tmpName = $filmData['posterInfo']['tmp_name'];

        if (!empty($posterName) && $posterError === UPLOAD_ERR_OK) {
            $posterName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $posterName);
            $fileInfo = pathinfo($posterName);
            $fileName = $fileInfo['filename'] . "_" . $filmId . "." . $fileInfo['extension'];

            $filmDir = "images/film_posters/";
            $destPath = $filmDir . $fileName;
            $currentPoster = $filmDir . $film->Poster;

            if (file_exists($currentPoster) && is_file($currentPoster)) {
                unlink($currentPoster);
            }

            if (!move_uploaded_file($tmpName, $destPath)) {
                return [
                    'FileUploadException' => 'Error uploading file'
                ];
            }

            $film->Poster = $fileName;
        }

        try {
            $film->save();
        } catch (Exception $ex) {
            return ['DbException' => $ex->getMessage()];
        }

        return [];
    }

    public static function DeletePoster(int $filmId): bool {
        $film = self::GetFilmById($filmId);
        $filmDir = "images/film_posters/";
        $currentPoster = $filmDir . $film->Poster;

        if (file_exists($currentPoster) && is_file($currentPoster)) {
            unlink($currentPoster);
        }

        $film->Poster = null;

        try {
            $film->save();
            return true;
        }
        catch (Exception $e) {
            return false;
        }
    }

    public static function AddGenreToFilm(int $filmId, int $genreId): array
    {
        try {
            Core::getInstance()->DbContext->insert('filmgenres', [
                'FilmID' => $filmId,
                'GenreID' => $genreId
            ]);
        } catch (Exception $ex) {
            return ['error' => $ex->getMessage()];
        }

        return [];
    }

    public static function RemoveGenreFromFilm(int $filmId, int $genreId): array
    {
        try {
            Core::getInstance()->DbContext->delete('filmgenres', [
                'FilmID' => $filmId,
                'GenreID' => $genreId
            ]);
        } catch (Exception $ex) {
            return ['error' => $ex->getMessage()];
        }

        return [];
    }

    public static function AddCrewmemToFilm(int $filmId, int $personId, int $roleId): array
    {
        try {
            Core::getInstance()->DbContext->insert('filmcredits', [
                'FilmID' => $filmId,
                'PersonID' => $personId,
                'RoleTypeID' => $roleId
            ]);
        } catch (Exception $ex) {
            return ['error' => $ex->getMessage()];
        }

        return [];
    }

    public static function RemoveCrewmemFromFilm(int $filmId, int $personId, int $roleId): array
    {
        try {
            Core::getInstance()->DbContext->delete('filmcredits', [
                'FilmID' => $filmId,
                'PersonID' => $personId,
                'RoleTypeID' => $roleId
            ]);
        } catch (Exception $ex) {
            return ['error' => $ex->getMessage()];
        }

        return [];
    }

    private static function GetFilmById(int $filmId): ?Film
    {
        $filmData = self::findById($filmId);
        if (!$filmData)
            return null;

        $film = new Film();
        $film->FilmID = $filmData['FilmID'];
        $film->Title = $filmData['Title'];
        $film->ReleaseDate = $filmData['ReleaseDate'];
        $film->Runtime = $filmData['Runtime'];
        $film->Plot = $filmData['Plot'];
        $film->Poster = $filmData['Poster'];

        return $film;
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['title'])) {
            $errors['title'] = 'Title is required.';
        } elseif (!is_string($data['title']) || mb_strlen($data['title']) > 255) {
            $errors['title'] = 'Title must be a string up to 255 characters.';
        }

        if (empty($data['releaseDate'])) {
            $errors['releaseDate'] = 'Release Date is required.';
        }
        else {
            $d = DateTime::createFromFormat('Y-m-d', $data['releaseDate']);
            if (!($d && $d->format('Y-m-d') === $data['releaseDate'])) {
                $errors['releaseDate'] = 'Release date must be a valid date in YYYY-MM-DD format.';
            }
        }

        if (empty($data['runtime']))
        {
            $errors['runtime'] = 'Runtime is required.';
        }
        elseif (!ctype_digit($data['runtime']) || (int)$data['runtime'] <= 0) {
            $errors['runtime'] = 'Runtime must be a positive integer.';
        }

        if (empty($data['plot'])) {
            $errors['plot'] = 'Plot is required.';
        }
        elseif (!is_string($data['plot'])) {
            $errors['plot'] = 'Plot must be a string.';
        }

        return $errors;
    }
}