<?php

namespace App\Services\AuthService;


interface AuthManager{

    public function login(array $data);
    
    public function register(array $data);

    public function logout($user);

}