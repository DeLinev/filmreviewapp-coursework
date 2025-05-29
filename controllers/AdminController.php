<?php

namespace controllers;

use classes\attributes\Authorize;
use classes\Controller;

#[Authorize('Admin')]
class AdminController extends Controller
{
    public function indexAction()
    {
        return $this->view();
    }
}