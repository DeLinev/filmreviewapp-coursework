<?php
namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use classes\Core;
use models\User;

class UsersController extends Controller {

    #[Authorize('User')]
    public function indexAction(): array
    {
        return $this->view();
    }

    #[Authorize('User')]
    public function profileAction()
    {
        $user_id = User::GetCurrentUserId();
        $user = User::GetCurrentUser();

        if ($this->isPost) {
            if ($user_id != $this->post->UserId)
                return $this->view(params: [
                    'user' => $user,
                    'error' => 'You tried to update a different user'
                ]);

            $username_error = self::ValidateUsername($this->post->Username);
            if ($username_error)
                return $this->view(params: [
                    'user' => $user,
                    'error' => $username_error
                ]);

            $result = User::UpdateCurrentUser($this->post->UserId, $this->post->Username,
                $this->post->Password, $_FILES['ProfilePicture']);

            if (!$result['isSuccess'])
                return $this->view(params: [
                    'user' => $user,
                    'error' => $result['error']
                ]);
            else {
                $updatedUser = User::GetCurrentUser();
                return $this->view(params: [
                    'user' => $updatedUser
                ]);
            }
        }

        return $this->view(params: [
            'user' => $user
        ]);
    }

    #[Authorize('User')]
    public function detailsAction(int $id)
    {
        $user_id = User::GetCurrentUserId();

        $user = User::findById($id);
        if (!$user)
            Core::getInstance()->error(404);

        return $this->view(params: [
            'user' => $user
        ]);
    }

    public function loginAction()
    {
        if (User::IsUserLoggedIn())
            $this->redirect('/films');

        if ($this->isPost) {
            $user = User::FindUser($this->post->username, $this->post->password);
            if (!empty($user)) {
                User::LoginUser($user);
                $this->redirect('/films');
            } else {
                $this->addErrorMessage('Invalid username or password');
            }
        }

        return $this->view();
    }

    public function registerAction() {
        if (User::IsUserLoggedIn())
            $this->redirect('/films');

        if ($this->isPost) {
            $user = User::FindUserByUsername($this->post->username);
            if ($user)
                $this->addErrorMessage('The username is already taken');
            if($this->post->password !== $this->post->password_repeat)
                $this->addErrorMessage('Passwords do not match');

            $username_error = self::ValidateUsername($this->post->username);
            if ($username_error)
                $this->addErrorMessage($username_error);

            $password_error = self::ValidatePassword($this->post->password);
            if ($password_error)
                $this->addErrorMessage($password_error);

            if ($this->IsModelStateValid()) {
                User::RegisterUser($this->post->username, $this->post->password);
                $this->redirect('/');
            }
        }

        return $this->view();
    }

    public function deleteAvatarAction(int $userId)
    {
        if (User::GetCurrentUserId() != $userId)
            return [
                'isSuccess' => false,
                'error' => 'You tried to delete avatar of a different user'
            ];

        $isSuccess = User::DeleteUserAvatar($userId);
        if ($isSuccess)
            return [
                'isSuccess' => true,
            ];
        else
            return [
                'isSuccess' => false,
                'error' => 'Error occured while deleting the avatar'
            ];
    }

    public function logoutAction() {
        User::LogoutUser();
        $this->redirect('/users/login');
    }

    #[Authorize('User')]
    public function getUsersAction(?string $username = null): array
    {
        if (empty($username))
            $users = User::GetAll();
        else
            $users = User::FilterUsers($username);

        // Older installations return every column from FilterUsers.
        $publicFields = array_flip(['UserId', 'Username', 'ProfilePicture']);
        return [
            'users' => array_map(fn($user) => array_intersect_key($user, $publicFields), $users)
        ];
    }

    public static function getUserReviewsAction(int $userId): array
    {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            http_response_code(403);
            return ["error" => "You must be logged in to view users"];
        }

        $userReviews = User::GetUserReviews($userId, $currentUserId);

        return ['userReviews' => $userReviews];
    }

    public static function currentUserRolesAction(): array
    {
        return ['roles' => User::GetCurrentUserRoles()];
    }

    private static function ValidateUsername($username): ?string
    {
        $name_len = strlen($username);

        if ($name_len === 0)
            return 'Username cannot be empty';
        if ($name_len > 25)
            return 'Username cannot be longer than 25 characters';
        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username))
            return "Username can only contain letters, numbers, dots, underscores, or hyphens";

        return null;
    }


    private static function ValidatePassword($password): ?string
    {
        $password_len = strlen($password);

        if ($password_len === 0)
            return 'Password cannot be empty';
        if ($password_len > 25)
            return 'Password cannot be longer than 25 characters';
        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $password))
            return "Password can only contain letters, numbers, dots, underscores, or hyphens";

        return null;
    }
}
