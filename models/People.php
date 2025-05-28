<?php

namespace models;

use classes\Core;
use classes\Model;

/**
 * @property int PersonID
 * @property string FullName
 * @property string Biography
 * @property string BirthDate
 * @property string DeathDate
 * @property string ProfilePicture
 */
class People extends Model
{
    public static string $primaryKey = 'PersonID';
    public static string $tableName = "people";

    public static function FilterCast(string $name = null)
    {
        return Core::getInstance()->DbContext->call('FilterCast', [
            'name' => $name
        ]);
    }
}
