<?php

namespace models;

use classes\Model;
use Exception;

/**
 * @property int GenreId
 * @property string GenreName
 */
class Genre extends Model
{
    public static string $primaryKey = 'GenreID';
    public static string $tableName = "genres";
}