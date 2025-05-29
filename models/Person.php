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
class Person extends Model
{
    public static string $primaryKey = 'PersonID';
    public static string $tableName = "people";

    public static function FilterCast(string $name = null): array
    {
        return Core::getInstance()->DbContext->call('FilterCast', [
            'name' => $name
        ]);
    }

    public static function GetPersonFilms(int $personId, string $role): array
    {
        return Core::getInstance()->DbContext->call('GetPersonFilms', [
            'personId' => $personId,
            'role' => $role
        ]);
    }

    public static function GetMostPopularRole(int $personId): string
    {
        $response  = Core::getInstance()->DbContext->call('GetMostPopularRoleForPerson', ['personId' => $personId]);
        if (empty($response))
            return "Actor";
        return $response[0]['RoleName'];
    }
}
