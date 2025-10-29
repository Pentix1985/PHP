<?php

namespace Project\Http\Actions;

use Project\Http\Request;
use Project\Http\Response;

interface ActionsInterface
{
    public function handle(Request $request): Response;
}