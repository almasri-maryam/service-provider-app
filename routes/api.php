<?php

use App\Http\Controllers\Client\FavoriteController;
use App\Http\Controllers\Global\CategoryController;
use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\OrderControler;
use App\Http\Controllers\Client\ServiceController as ClientServiceController;
use App\Http\Controllers\global\ServiceController;
use App\Http\Controllers\Provider\AuthController as ProviderAuthController;
use App\Http\Controllers\Provider\OrderController;
use App\Http\Controllers\Provider\ServiceController as ProviderServiceController;
use Illuminate\Support\Facades\Route;


// Client
Route::prefix("client")->group(function () {
    Route::post("register", [AuthController::class, "register"]);
    Route::post("login", [AuthController::class, "login"]);
    Route::middleware("auth:api")->group(function () {
        Route::get("profile", [AuthController::class, "profile"]);
        // Categories for Clients
        Route::prefix("categories")->group(function () {
            Route::get("/", [CategoryController::class, "index"]);
        });
        
        // Services for Clients
            Route::prefix("services")->group(function () {
            Route::get("/", [ServiceController::class, "index"]);
            Route::get("/{id}", [ClientServiceController::class, "show"]);
            Route::get("/category/{categoryId}", [ClientServiceController::class, "byCategory"]);
            Route::get("/provider/{providerId}", [ClientServiceController::class, "byProvider"]);
        }); 

        //order for client 
        Route::prefix("orders")->group(function(){
            Route::get("" ,[ OrderControler::class , "index"]);
            Route::post("create" ,[ OrderControler::class , "store"]);
            Route::get("order-status/{id}" , [OrderControler::class , "orderStatus"]);
            Route::delete("delete/{id}" , [OrderControler::class  , "destroy"]);
        });

        //fav order for client 
        Route::prefix("favorite-service")->group(function(){
            Route::get("" ,[ FavoriteController::class , "index"]);
            Route::post("create" ,[ FavoriteController::class , "store"]);
            Route::delete("/{id}" , [FavoriteController::class , "destroy"]);
        });
        
    });
});

// Provider
Route::prefix("provider")->group(function () {
    Route::post("register", [ProviderAuthController::class, "register"]);
    Route::post("login", [ProviderAuthController::class, "login"]);
    Route::middleware("auth:api")->group(function () {
        Route::get("profile", [ProviderAuthController::class, "profile"]);
        
        // Categories for Providers
        Route::prefix("categories")->group(function () {
            Route::get("/", [CategoryController::class, "index"]);
        });
        
        // Services for Providers
         Route::prefix("services")->group(function () {
            Route::get("/", [ProviderServiceController::class, "index"]);
            Route::get("/{id}", [ProviderServiceController::class, "show"]);
            Route::post("/", [ProviderServiceController::class, "store"]);
            Route::put("/{id}", [ProviderServiceController::class, "update"]);
            Route::delete("/{id}", [ProviderServiceController::class, "destroy"]);
        });

        //order for Providers
        Route::prefix("orders")->group(function(){
            Route::get("" , [ OrderController::class , "index"]);
        });
        
    });
});
