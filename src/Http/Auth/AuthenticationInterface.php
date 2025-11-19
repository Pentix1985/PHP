<?php

namespace Project\Http\Auth;

use Project\Http\Request;
use Project\Person;

interface AuthenticationInterface
{
    public function user(Request $request): Person;
}