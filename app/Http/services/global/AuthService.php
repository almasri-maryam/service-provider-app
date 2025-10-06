<?php

namespace App\Http\Services\Global;

use App\Enums\RoleUserEnum;
use App\Exceptions\GeneralException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function Register($attrs, $role = RoleUserEnum::Client)
    {
        $attrs['password'] = Hash::make($attrs['password']);
        $user = User::create(array_merge(
            $attrs,
            [
                "role" => $role
            ]
        ));
        $user->access_token = $user->createToken("API Token")->accessToken;
        return $user;
    }

    
    public function login( $atrr , $role = RoleUserEnum::Client){
        if (Auth::attempt( 
          [ 
            'email' => $atrr["email"], 
            'password' => $atrr["password"],
            'role' => $role ,
        ])){
            $user = User::find(Auth::id()) ;
            if($role == RoleUserEnum::Admin) return $user;
            $user->access_token = $user->createToken("api Token")->accessToken;
            return $user;
        }
        throw new GeneralException("invailed cordentials" , code:401);
    }

    public function profile(){
        return Auth::user();
    }

}
