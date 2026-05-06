<?php

namespace App\Http\Controllers;

use App\Http\Requests\Updatereq;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // get user
    public function getUsers(Request $request){
        $users = User::where('role','user')->get();
        return response()->json([
            'status'=>'ok',
            'data'=>$users
        ],200);
    }

    //update user 
    public function updateUser(Updatereq $request, $nisn){
        $user = User::where('nisn',$nisn)->firstOrFail();

        $data = $request->only(['name','email','nisn']);
        if($request->filled('password')){
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);

        return response()->json([
            'status'=>'ok',
            'message'=>'Data berhasil diperbarui.'
        ],200);
    }

    //delete user
    public function deleteUser(Request $request, $nisn){
       $user = User::where('nisn',$nisn)->firstOrFail();

       $user->delete();
       return response()->json([
        'status'=>'ok',
        'message'=>'Data berhasil dihapus.'
       ],200);
    }
}
