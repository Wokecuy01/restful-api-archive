<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Registerreq extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'nisn' => 'required|digits:10|unique:users,nisn',
            'email'=>'required|email|unique:users,email',
            'name'=>'required',
            'password'=>[
                'required',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[!@#$%&*?]/',
                'confirmed'
            ]
        ];
    }

    public function messages() {
        return [
            'nisn.required'=>'Nisn harus diisi',
            'nisn.digits'=>'Format Nisn tidak valid',
            'nisn.unique'=>'NISN sudah terdaftar',
            'email.required'=>'Email harus diisi',
            'email.email'=>'Format email tidak valid',
            'email.unique'=>'Email sudah terdaftar',
            'name.required'=>'Nama harus diisi',
            'password.required'=>'Password harus diisi',
            'password.min'=>'Password harus terdiri minimal 8 karakter',
            'password.regex'=>[
                "Password harus mengandung huruf besar dan kecil",
                "Password harus mengandung simbol"
            ],
            'password.confrimed'=> 'Konfirmasi password tidak sesuai'
        ];
    }
}
