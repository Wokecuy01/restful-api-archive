<?php

namespace App\Http\Controllers;

use App\Http\Requests\Loginreq;
use App\Http\Requests\Registerreq;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // register user
       public function register(Registerreq $request){
        $user = User::create([
            'nisn'=>$request->nisn,
            'email'=>$request->email,
            'name'=>$request->name,
            'password'=> Hash::make($request->password)
        ])->refresh();

        return response()->json([
            'status'=>'ok',
            'data'=>[
                'nisn'=>$user->nisn,
                'name'=>$user->name,
                'email'=>$user->email,
                'role'=>$user->role,
                'created_at'=>$user->created_at
            ],
            'message'=>'Pendaftaran berhasil.'
        ],201);
    }

    //login controller
    public function Login(Loginreq $request){
        $user = User::where('email',$request->email)->first();

        if(!$user || !Hash::check($request->password, $user->password)){
            return response()->json([
                'status'=>'error',
                'message'=>'Email atau password salah'
            ],401);
        }
        $scoope = $user->role === 'admin'? ['admin']:['user'];
        $token = $user->createToken('access_token',$scoope, now()->addMinute(15))->plainTextToken;

        return response()->json([
            'status'=>'ok',
            'data'=>[
                'user'=>$user,
                'token'=>$token,
                'scoope'=>$scoope
            ]
        ],200);
    }

    //logout controller
    public function Logout(Request $request){
        $user = $request->user();

        $user->tokens()->delete();

        return response()->json([
            'status'=>'ok',
            'message'=>'Access token berhasil dinonaktifkan.'
        ],200);
    }
}
