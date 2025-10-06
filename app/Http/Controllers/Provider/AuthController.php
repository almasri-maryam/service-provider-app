<?php

namespace App\Http\Controllers\Provider;

use App\Enums\RoleUserEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\global\LoginRequest;
use App\Http\Requests\global\RegisterRequest;
use App\Http\Resources\Global\ProfileResource;
use App\Http\Services\Global\AuthService;

class AuthController extends Controller
{
    protected $authService ;

    public function __construct(AuthService $authService){
        $this->authService = $authService ;
    }
    public function register(RegisterRequest $request){

        $attr = $request->validated() ;
        $user =  $this->authService->Register($attr , RoleUserEnum::Provider);
        return $this->success(new ProfileResource($user) , "Provider registered successfully");
    }


    public function login(LoginRequest $request){
        $attr = $request->validated();
        $user = $this->authService->login($attr , RoleUserEnum::Provider);
        return $this->success(new ProfileResource($user) , "Provider logged in successfully");
    }



    public function profile(){
        $user = $this->authService->profile() ;
        return $this->success(new ProfileResource($user));
    }
    
}
