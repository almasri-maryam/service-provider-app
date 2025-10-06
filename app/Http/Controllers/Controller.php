<?php 

namespace App\Http\Controllers;
abstract class Controller{
public function success($data , $massage= "Success" , $code = 200) {
return response()->json([
    "status_code" => $code , 
    "massage" => $massage ,
    "data" => $data ,
] , $code);
}}

