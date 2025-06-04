<?php

namespace models;

use classes\Core;
use classes\Model;
use Exception;

/**
 * @property int GenreID
 * @property string GenreName
 */
class Genre extends Model
{
    public static string $primaryKey = 'GenreID';
    public static string $tableName = "genres";

    public static function AddGenre($genreData): array
    {
        $errors = self::validate($genreData);
        if (!empty($errors))
            return $errors;

        $newGenre = new Genre();
        $newGenre->GenreName = $genreData['genrename'];

        try {
            $newGenre->save();
        } catch (Exception $ex) {
            return ['DbException' => $ex->getMessage()];
        }

        return [];
    }

    public static function UpdateGenre($genreId, $genreData): array
    {
        $errors = self::validate($genreData);
        if (!empty($errors))
            return $errors;

        $genre = self::GetGenreById($genreId);
        $genre->GenreName = $genreData['genrename'];

        try {
            $genre->save();
        } catch (Exception $ex) {
            return ['DbException' => $ex->getMessage()];
        }

        return [];
    }

    public static function FilterGenres(string $genreName): array
    {
        return Core::getInstance()->DbContext->call('FilterGenres', ['GenreName' => $genreName]);
    }

    public static function GetGenreById($genreID): ?Genre
    {
        $genreData = self::findById($genreID);
        if (!$genreData)
            return null;

        $genre = new Genre();
        $genre->GenreID = $genreData['GenreID'];
        $genre->GenreName = $genreData['GenreName'];
        return $genre;
    }

    private static function validate($genreData): array
    {
        $errors = [];

        if (empty($genreData['genrename'])) {
            $errors['genrename'] = 'Genre name is required.';
        } elseif (!is_string($genreData['genrename']) || mb_strlen($genreData['genrename']) > 50) {
            $errors['genrename'] = 'Genre name must be a string up to 50 characters.';
        }

        return $errors;
    }
}