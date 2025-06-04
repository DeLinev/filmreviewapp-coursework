<?php

namespace models;

use classes\Get;
use classes\Model;
use classes\Core;

/**
 * @property int UserId
 * @property string Username
 * @property string PasswordHash
 * @property string ProfilePicture
 * @property string CreatedAt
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

    public static function GetCurrentUserRoles(): array
    {
        $currentUserId = self::GetCurrentUserId();
        if (empty($currentUserId))
            return [];

        $response = Core::getInstance()->DbContext->call('GetUserRoles', [
            'userId' => $currentUserId
        ]);

        return array_column($response, 'RoleName');
    }

    public static function IsUserLoggedIn(): bool
    {
        return !empty(Core::getInstance()->session->get("user"));
    }

    public static function IsAdmin(): bool
    {
        $roles = self::GetCurrentUserRoles();
        if (in_array("Admin", $roles))
            return true;

        return false;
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

    public static function UpdateCurrentUser(int $userId, string $username, string $password, array $fileInfo) {
        $user = User::GetUserById($userId);

        if (!password_verify($password, $user->PasswordHash)) {
            return [
                'isSuccess' => false,
                'error' => 'Incorrect password'
            ];
        }

        if (isset($fileInfo['name']) && $fileInfo['error'] === UPLOAD_ERR_OK) {
            $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileInfo["name"]);
            $info = pathinfo($fileName);
            $fileName = $info['filename'] . '_' . $user->UserId . '.' . $info['extension'];
            $user_dir = "images/user_avatars/";
            $dest_path = $user_dir . $fileName;
            $current_profile_picture = $user_dir . $user->ProfilePicture;

            $user->ProfilePicture = $fileName;
        }

        $user->Username = $username;

        try {
            $user->save();

            if (isset($current_profile_picture) && file_exists($current_profile_picture) && is_file($current_profile_picture)) {
                unlink($current_profile_picture);
            }

            if (isset($dest_path) && !move_uploaded_file($fileInfo['tmp_name'], $dest_path)) {
                return [
                    'isSuccess' => false,
                    'error' => 'Error uploading file'
                ];
            }

            $userData = self::FindUser($username, $password);
            self::LoginUser($userData);
        }
        catch (\Exception $e) {
            return [
                'isSuccess' => false,
                'error' => 'Error saving profile data. Most likely user with this name already exists'
            ];
        }

        return [
            'isSuccess' => true,
        ];
    }

    public static function DeleteUserAvatar(int $userId)
    {
        $user = self::GetUserById($userId);
        $user_dir = "images/user_avatars/";
        $current_profile_picture = $user_dir . $user->ProfilePicture;

        if (file_exists($current_profile_picture) && is_file($current_profile_picture)) {
            unlink($current_profile_picture);
        }

        $user->ProfilePicture = null;

        try {
            $user->save();
            return true;
        }
        catch (\Exception $e) {
            return false;
        }
    }

    public static function FilterUsers(string $username): array
    {
        return Core::getInstance()->DbContext->call('FilterUsers', ["username" => $username]);
    }

    public static function GetUserReviews(int $userId, int $currentUserId): array
    {
        return Core::getInstance()->DbContext->call('GetUserReviews', ["userId" => $userId, "currentUserId" => $currentUserId]);
    }

    public static function GetUserWatchlist(int $userId, int $year = null, string $genre = null, string $title = null): array
    {
        return Core::getInstance()->DbContext->call('FilterWatchlist', [
            "userId" => $userId,
            "year" => $year,
            "genre" => $genre,
            "title" => $title
        ]);
    }

    private static function GetUserById(int $userId) {
        $userData = self::findById($userId);
        $user = new User();
        $user->UserId = $userData["UserId"];
        $user->Username = $userData["Username"];
        $user->PasswordHash = $userData["PasswordHash"];
        $user->ProfilePicture = $userData["ProfilePicture"];
        $user->CreatedAt = $userData["CreatedAt"];
        return $user;
    }
}