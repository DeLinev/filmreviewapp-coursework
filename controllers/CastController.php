<?php

namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;
use classes\Core;
use models\Person;
use models\Role;
use models\User;

#[Authorize('User')]
class CastController extends Controller {
//    public function indexAction(string $name = null): array
//    {
//        if (!User::IsUserLoggedIn())
//            $this->redirect('/');
//
//        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);
//        $people = Person::FilterCast($name);
//
//        return $this->view(params: [
//            'get' => $get,
//            'people' => $people,
//        ]);
//    }

    public function indexAction(string $name = null, int $page = 1, int $perPage = 5): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);
        $paginationData = Person::GetPaginatedCast($name, $page, $perPage);

        return $this->view(params: [
            'get' => $get,
            'people' => $paginationData['people'],
            'pagination' => $paginationData['pagination']
        ]);
    }

    public function detailsAction(int $id, string $role = null): array
    {
        if (!User::IsUserLoggedIn())
            $this->redirect('/');

        $person = Person::findById($id);
        if (!$person)
            Core::getInstance()->error(404);

        if (!$role)
            $role = Person::GetMostPopularRole($id);

        $films = Person::GetPersonFilms($id, $role);
        $roles = Role::GetAll();
        $get = array_filter($this->get->getAll(), fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);
        $get['role'] = $role;

        return $this->view(params: [
            'person' => $person,
            'films' => $films,
            'get' => $get,
            'roles' => $roles,
        ]);
    }
}