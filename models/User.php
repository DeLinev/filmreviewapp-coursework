<?php

namespace models;

use classes\Model;
use classes\Core;

/**
 * @property int UserId
 * @property string Username
 * @property string PasswordHash
 * @property string ProfilePicture
 * @property string CreatedAt
 * @property int isAdmin
 */
class User extends Model
{
    public static string $tableName = "users";
    public static string $primaryKey = "UserId";

    public static function FindUser($username, $password): ?array
    {
        $rows = self::findByCondition(["Username" => $username]);
        if (!empty($rows)) {
            $user = $rows[0];
            if (password_verify($password, $user["PasswordHash"])) {
                return $user;
            }
        }
        return null;
    }

    public static function FindUserByUsername($username): ?array
    {
        $rows = self::findByCondition(["Username" => $username]);
        if (!empty($rows)) {
            return $rows[0];
        }
        return null;
    }

    public static function IsUserLoggedIn(): bool
    {
        return !empty(Core::getInstance()->session->get("user"));
    }

    public static function GetCurrentUserId(): ?int
    {
        $user = Core::getInstance()->session->get("user");
        if (empty($user)) {
            return null;
        }

        return $user["UserId"];
    }

    public static function GetCurrentUserUsername(): ?string
    {
        $user = Core::getInstance()->session->get("user");
        if (empty($user)) {
            return null;
        }

        return $user["Username"];
    }

    public static function GetCurrentUser(): ?array
    {
        $user = Core::getInstance()->session->get("user");
        if (empty($user)) {
            return null;
        }

        return $user;
    }

    public static function LoginUser($user) {
        Core::getInstance()->session->set("user", $user);
    }

    public static function LogoutUser() {
        Core::getInstance()->session->remove("user");
    }

    public static function RegisterUser($username, $password) {
        $user = new User();
        $user->Username = $username;
        $user->PasswordHash = password_hash($password, PASSWORD_DEFAULT);
        $user->save();
    }
}