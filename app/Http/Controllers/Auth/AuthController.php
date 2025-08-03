<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Services\AuthService\AuthManager;
use App\Http\Controllers\ApiController;
use App\Models\User;


class AuthController extends ApiController
{
    protected AuthManager $authManager;

    public function __construct(AuthManager $authManager){
        $this->authManager = $authManager;
    }

    public function store(AuthRequest $request){
        $user = $this->authManager->login($request->validated());

        return response()->json(['data' => $user]);
    }

    public function register(AuthRequest $request){
        $user = $this->authManager->register($request->validated());

        return $this->success(['data' => $user], Response::HTTP_OK);
    }

    public function logout(Request $request){
        $user = $this->authManager->logout($request->user());
        return $this->success(['data' => $user], 200);
    }

    public function composeUserData(string $token, string $clientName, User $user){
        $data = ['token' => $token, 'token_name' => $clientName];
        return $data;
    }

}
