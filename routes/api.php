<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

//rate limit 
RateLimiter::for('api',function(Request $request){
    return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
});


Route::middleware('throttle:api')->group(function() {

        Route::get('/user', function (Request $request) {
            return $request->user();
        })->middleware('auth:sanctum');

        // auth route
        Route::post('/register',[AuthController::class, 'register']);
        Route::post('/auth/access-token',[AuthController::class, 'login']);
        Route::post('/logout',[AuthController::class, 'logout'])->middleware('auth:sanctum');

        // admin route
        Route::middleware(['auth:sanctum','abilities:admin'])->group(function () {
            Route::get('/users',[AdminController::class, 'getUsers']);
            Route::patch('/users/{nisn}',[AdminController::class,'updateUser']);
            Route::delete('/users/{nisn}',[AdminController::class,'deleteUser']);
        });    

        // user route
        Route::middleware(['auth:sanctum','abilities:user'])->group(function(){
            Route::get('/my/grades',[UserController::class,'getGrades']);
            Route::post('/my/grades',[UserController::class,'submitGrade']);
        });
});
