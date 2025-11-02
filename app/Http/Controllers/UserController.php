<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserStoreRequest;
use App\Interface\UserInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserInterface $userRepository){}
    public function register(UserStoreRequest $request)
    {
        return $this->userRepository->register( $request);
    }
}
