<?php


namespace App\Interface;

use App\Http\Requests\UserStoreRequest;

interface  UserInterface
{
    public function register($request);
}