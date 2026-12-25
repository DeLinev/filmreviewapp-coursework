<?php

namespace classes\attributes;

use Attribute;

#[Attribute]
class Authorize {
    public array $roles;

    public function __construct(...$roleNames)
    {
        $this->roles = $roleNames;
    }
}