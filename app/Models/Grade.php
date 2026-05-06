<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    //
    protected $fillable = ['matematika','bahasa_indonesia','bahasa_inggris'];
    protected $hidden = ['id','user_id','updated_at','created_at'];
    public function user(){
        return $this->belongsTo(User::class);
    }
 }
