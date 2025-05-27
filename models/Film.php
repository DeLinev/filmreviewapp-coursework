<?php

namespace models;

use classes\Model;
use classes\Core;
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
//            var_dump($procedure);
            return Core::getInstance()->DbContext->call($procedure, [
                'year' => $year,
                'genre' => $genre,
                'title' => $title]);
        }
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
}