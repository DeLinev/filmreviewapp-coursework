<?php

namespace models;

use classes\Model;
use classes\Core;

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

    public function __construct()
    {
        parent::__construct();
    }
}