<?php

namespace App\Http\Controllers;

use App\Http\Requests\Submitreq;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // handle get
    public function getGrades(Request $request){
        $user = $request->user();
        $grades = $user->grades;

        return response()->json([
            'status'=>'ok',
            'data' => $grades
        ],200);
    }

    //submit grades
    public function submitGrade(Submitreq $request){
        $user = $request->user();
        $user->grades()->create($request->only(['matematika','bahasa_indonesia','bahasa_inggris']));

        return response()->json([
            'status'=>'ok',
            'message'=>'Nilai rapor berhasil disimpan.'
        ],201);
    }
}
