<?php

namespace models;

use classes\Core;
use classes\Model;
use DateTime;
use Exception;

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

    public static function FilterCastWithPagination(string $name = null, int $limit = 5, int $offset = 0): array
    {
        return Core::getInstance()->DbContext->call('FilterCastWithPagination', [
            'name' => $name,
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    public static function CountFilteredCast($name = null): int
    {
        $result = Core::getInstance()->DbContext->call("CountFilteredCast", [
            'name' => $name,
        ]);

        return $result[0]['total_count'] ?? 0;
    }

    public static function GetPaginatedCast(string $name = null, int $page = 1, int $perPage = 5): array
    {
        $offset = ($page - 1) * $perPage;
        $cast = self::FilterCastWithPagination($name, $perPage, $offset);
        $totalCount = self::CountFilteredCast($name);
        $totalPages = ceil($totalCount / $perPage);

        return [
            'people' => $cast,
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

    public static function AddPerson(array $personData): array
    {
        $errors = self::validate($personData);
        if (!empty($errors))
            return $errors;

        $newPerson = new Person();
        $newPerson->FullName = $personData['fullname'];
        $newPerson->Biography = $personData['biography'];
        $newPerson->BirthDate = empty($personData['birthdate']) ? null : $personData['birthdate'];
        $newPerson->DeathDate = empty($personData['deathdate']) ? null : $personData['deathdate'];

        try {
            $newPerson->save();
        } catch (Exception $e) {
            return ['DbException' => $e->getMessage()];
        }

        $personId = Core::getInstance()->DbContext->getLastInsertedId();

        $posterName = $personData['posterInfo']['name'];
        $posterError = $personData['posterInfo']['error'];
        $tmpName = $personData['posterInfo']['tmp_name'];

        if (!empty($posterName) && $posterError === UPLOAD_ERR_OK) {
            $posterName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $posterName);
            $fileInfo = pathinfo($posterName);
            $fileName = $fileInfo['filename'] . "_" . $personId . "." . $fileInfo['extension'];

            $peopleDir = "images/person_posters/";
            $destPath = $peopleDir . $fileName;
            if (!move_uploaded_file($tmpName, $destPath)) {
                return [
                    'FileUploadException' => 'Error uploading file'
                ];
            }

            $newPerson->PersonID = $personId;
            $newPerson->ProfilePicture = $fileName;

            try {
                $newPerson->save();
            } catch (Exception $ex) {
                return ['DbException' => $ex->getMessage()];
            }
        }

        return [];
    }

    public static function UpdatePerson(int $personId, array $personData): array
    {
        $errors = self::validate($personData);
        if (!empty($errors))
            return $errors;

        $person = self::GetPersonById($personId);
        if (!$person)
            return ['error' => 'Person not found'];

        $person->FullName = $personData['fullname'];
        $person->Biography = $personData['biography'];
        $person->BirthDate = empty($personData['birthdate']) ? null : $personData['birthdate'];
        $person->DeathDate = empty($personData['deathdate']) ? null : $personData['deathdate'];

        $posterName = $personData['posterInfo']['name'];
        $posterError = $personData['posterInfo']['error'];
        $tmpName = $personData['posterInfo']['tmp_name'];

        if (!empty($posterName) && $posterError === UPLOAD_ERR_OK) {
            $posterName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $posterName);
            $fileInfo = pathinfo($posterName);
            $fileName = $fileInfo['filename'] . "_" . $personId . "." . $fileInfo['extension'];

            $peopleDir = "images/person_posters/";
            $destPath = $peopleDir . $fileName;
            $currentPoster = $peopleDir . $person->ProfilePicture;

            if (file_exists($currentPoster) && is_file($currentPoster)) {
                unlink($currentPoster);
            }

            if (!move_uploaded_file($tmpName, $destPath)) {
                return [
                    'FileUploadException' => 'Error uploading file'
                ];
            }

            $person->ProfilePicture = $fileName;
        }

        try {
            $person->save();
        } catch (Exception $ex) {
            return ['DbException' => $ex->getMessage()];
        }

        return [];
    }

    public static function DeletePersonProfilePicture($personId): bool
    {
        $person = self::GetPersonById($personId);
        $peopleDir = "images/person_posters/";
        $currentProfilePicture = $peopleDir . $person->ProfilePicture;

        if (file_exists($currentProfilePicture) && is_file($currentProfilePicture)) {
            unlink($currentProfilePicture);
        }

        $person->ProfilePicture = null;

        try {
            $person->save();
            return true;
        } catch (Exception $ex) {
            return false;
        }
    }

    public static function GetPersonById(int $personId): ?Person
    {
        $personData = self::findById($personId);
        if (!$personData)
            return null;

        $person = new Person();
        $person->PersonID = $personData['PersonID'];
        $person->FullName = $personData['FullName'];
        $person->Biography = $personData['Biography'];
        $person->BirthDate = $personData['BirthDate'];
        $person->DeathDate = $personData['DeathDate'];
        $person->ProfilePicture = $personData['ProfilePicture'];
        return $person;
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['fullname'])) {
            $errors['fullname'] = 'Full name is required.';
        } elseif (!is_string($data['fullname']) || mb_strlen($data['fullname']) > 100) {
            $errors['fullname'] = 'Full name must be a string up to 100 characters.';
        }

        if (isset($data['biography']) && !is_string($data['biography'])) {
            $errors['biography'] = 'Biography must be a string.';
        }

        if (!empty($data['birthdate'])) {
            $d = DateTime::createFromFormat('Y-m-d', $data['birthdate']);
            if (!($d && $d->format('Y-m-d') === $data['birthdate'])) {
                $errors['birthdate'] = 'Birth date must be a valid date in YYYY-MM-DD format.';
            }
        }

        if (!empty($data['deathdate'])) {
            $d = DateTime::createFromFormat('Y-m-d', $data['deathdate']);
            if (!($d && $d->format('Y-m-d') === $data['deathdate'])) {
                $errors['deathdate'] = 'Death date must be a valid date in YYYY-MM-DD format.';
            }
        }

        return $errors;
    }
}
