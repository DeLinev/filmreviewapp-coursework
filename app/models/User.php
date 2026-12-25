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

    private const AVATAR_DIRECTORY = 'images/user_avatars/';
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private const MAX_FILE_SIZE = 5 * 1024 * 1024;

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

    public static function publicProfile(array $user): array
    {
        return array_intersect_key($user, array_flip(['UserId', 'Username', 'ProfilePicture']));
    }

    public static function GetCurrentUser(): ?array
    {
        $user = Core::getInstance()->session->get("user");
        if (empty($user)) {
            return null;
        }

        return self::publicProfile($user);
    }

    public static function LoginUser($user) {
        Core::getInstance()->session->set("user", self::publicProfile($user));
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

    public static function UpdateCurrentUser(int $userId, string $username, string $password, ?array $fileInfo = null): array
    {
        try {
            $user = self::validateUserAndPassword($userId, $password);
            if (!$user['isSuccess']) {
                return $user;
            }
            $userModel = $user['user'];

            $fileResult = self::handleFileUpload($fileInfo, $userModel);
            if (!$fileResult['isSuccess']) {
                return $fileResult;
            }

            $updateResult = self::updateUserData($userModel, $username, $fileResult['newFileName'] ?? null);
            if (!$updateResult['isSuccess']) {
                return $updateResult;
            }

            self::finalizeFileOperations($fileResult);

            self::refreshUserSession($username, $password);

            return ['isSuccess' => true];

        } catch (\Exception $e) {
            return [
                'isSuccess' => false,
                'error' => 'An unexpected error occurred while updating your profile'
            ];
        }
    }

    private static function validateUserAndPassword(int $userId, string $password): array
    {
        $user = User::GetUserById($userId);

        if (!$user) {
            return [
                'isSuccess' => false,
                'error' => 'User not found'
            ];
        }

        if (!password_verify($password, $user->PasswordHash)) {
            return [
                'isSuccess' => false,
                'error' => 'Incorrect password'
            ];
        }

        return [
            'isSuccess' => true,
            'user' => $user
        ];
    }

    private static function handleFileUpload(?array $fileInfo, $user): array
    {
        if (!$fileInfo || !isset($fileInfo['name']) || $fileInfo['error'] !== UPLOAD_ERR_OK) {
            return ['isSuccess' => true];
        }

        $validationResult = self::validateUploadedFile($fileInfo);
        if (!$validationResult['isSuccess']) {
            return $validationResult;
        }

        $newFileName = self::generateSafeFileName($fileInfo['name'], $user->UserId);

        return [
            'isSuccess' => true,
            'newFileName' => $newFileName,
            'tempPath' => $fileInfo['tmp_name'],
            'destPath' => self::AVATAR_DIRECTORY . $newFileName,
            'oldFilePath' => self::AVATAR_DIRECTORY . $user->ProfilePicture
        ];
    }

    private static function validateUploadedFile(array $fileInfo): array
    {
        if ($fileInfo['size'] > self::MAX_FILE_SIZE) {
            return [
                'isSuccess' => false,
                'error' => 'File size exceeds 5MB limit'
            ];
        }

        $extension = strtolower(pathinfo($fileInfo['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS)) {
            return [
                'isSuccess' => false,
                'error' => 'Invalid file type. Only images are allowed'
            ];
        }

        $imageInfo = getimagesize($fileInfo['tmp_name']);
        if ($imageInfo === false) {
            return [
                'isSuccess' => false,
                'error' => 'Invalid image file'
            ];
        }

        return ['isSuccess' => true];
    }

    private static function generateSafeFileName(string $originalName, int $userId): string
    {
        $info = pathinfo($originalName);
        $extension = strtolower($info['extension'] ?? '');
        $baseName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $info['filename']);

        return $baseName . '_' . $userId . '_' . time() . '.' . $extension;
    }

    private static function updateUserData($user, string $username, ?string $newFileName): array
    {
        try {
            $user->Username = $username;

            if ($newFileName) {
                $user->ProfilePicture = $newFileName;
            }

            $user->save();

            return ['isSuccess' => true];

        } catch (\Exception $e) {
            return [
                'isSuccess' => false,
                'error' => 'Username already exists or invalid data provided'
            ];
        }
    }

    private static function finalizeFileOperations(array $fileResult): void
    {
        if (!isset($fileResult['destPath'])) {
            return;
        }

        if (!move_uploaded_file($fileResult['tempPath'], $fileResult['destPath'])) {
            throw new \RuntimeException('Failed to save uploaded file');
        }

        if (isset($fileResult['oldFilePath']) &&
            file_exists($fileResult['oldFilePath']) &&
            is_file($fileResult['oldFilePath']) &&
            $fileResult['oldFilePath'] !== $fileResult['destPath']) {

            unlink($fileResult['oldFilePath']);
        }
    }

    private static function refreshUserSession(string $username, string $password): void
    {
        $userData = self::FindUser($username, $password);
        self::LoginUser($userData);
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

    public static function FilterUserWatchlistWithPagination(
        int $userId,
        int $year = null,
        string $genre = null,
        string $title = null,
        int $limit = 5,
        int $offset = 0,
    ) : array {
        return Core::getInstance()->DbContext->call('FilterUserWatchlistWithPagination', [
           'userId' => $userId,
           'year' => $year,
           'genre' => $genre,
           'title' => $title,
           'limit' => $limit,
           'offset' => $offset,
        ]);
    }

    public static function CountFilteredUserWatchlist(
        int $userId,
        int $year = null,
        string $genre = null,
        string $title = null
    ) : int {
        $result = Core::getInstance()->DbContext->call('CountFilteredUserWatchlist', [
            'userId' => $userId,
            'year' => $year,
            'genre' => $genre,
            'title' => $title
        ]);

        return $result[0]['total_count'] ?? 0;
    }

    public static function GetPaginatedUserWatchlist(
        int $userId,
        int $year = null,
        string $genre = null,
        string $title = null,
        int $page = 1,
        int $perPage = 5
    ) : array {
        $offset = ($page - 1) * $perPage;
        $films = self::FilterUserWatchlistWithPagination($userId, $year, $genre, $title, $perPage, $offset);
        $totalCount = self::CountFilteredUserWatchlist($userId, $year, $genre, $title);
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
