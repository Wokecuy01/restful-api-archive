<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix:'/v1.0'
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->redirectGuestsTo(fn ()=> null);
        $middleware->alias([
            'abilities'=> CheckAbilities::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // validation return json
        $exceptions->render(function (ValidationException $e){
            return response()->json([
                'status'=>'error',
                'message'=> 'Submit gagal. Silakan cek pesan error.',
                'errors'=>$e->errors()
            ],422);
        });

        //untuk notfound
        $exceptions->render(function (NotFoundHttpException $e){
            return response()->json([
                'status'=>'error',
                'message'=>'Path or record not found'
            ],404);
        });

        //untuk not authenticated
        $exceptions->render(function(AuthenticationException $e){
            return response()->json([
                'status'=>'error',
                'message'=>'Not authenticated'
            ],401);
        });

        //untuk permissions denied
        $exceptions->render(function (AccessDeniedHttpException $e){
            return response()->json([
                'status'=>'error',
                'message'=>'Permission denied.'
            ],403);
        });

        //rate limit
        $exceptions->render(function(ThrottleRequestsException $e){
            return response()->json([
                'status'=>'error',
                'message'=>'Too many Request'
            ],429);
        });
        // error database
        $exceptions->render(function(QueryException $e){
            return response()->json([
                'status'=>'error',
                'message'=>'Database Server Error'
            ],503);
        });
        //semua error
        $exceptions->render(function (Throwable $e){
            return response()->json([
                'status'=>'ok',
                'message'=>'Internal Server Error'
            ],500);
        });
    })->create();
