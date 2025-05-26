<?php
namespace controllers;

use classes\Controller;
use classes\Core;
use models\User;

class UsersController extends Controller {
    public function indexAction(): array
    {
        return $this->view();
    }

    public function profileAction()
    {
        if (!User::IsUserLoggedIn())
            $this->redirect('/');

        return $this->view();
    }

    public function loginAction()
    {
        if (User::IsUserLoggedIn())
            $this->redirect('/');

        if ($this->isPost) {
            $user = User::FindUser($this->post->username, $this->post->password);
            if (!empty($user)) {
                User::LoginUser($user);
                $this->redirect('/');
            } else {
                $this->addErrorMessage('Invalid username or password');
            }
        }

        return $this->view();
    }

    public function registerAction() {
        if ($this->isPost) {
            $user = User::FindUserByUsername($this->post->username);
            if ($user)
                $this->addErrorMessage('Invalid username');
            if($this->post->password !== $this->post->password_repeat)
                $this->addErrorMessage('Passwords do not match');
            if (strlen($this->post->username) === 0)
                $this->addErrorMessage('Username cannot be empty');
            if (strlen($this->post->password) === 0)
                $this->addErrorMessage('Password cannot be empty');

            if ($this->IsModelStateValid()) {
                User::RegisterUser($this->post->username, $this->post->password);
                $this->redirect('/');
            }
        }

        return $this->view();
    }

    public function logoutAction() {
        User::LogoutUser();
        $this->redirect('/users/login');
    }
}