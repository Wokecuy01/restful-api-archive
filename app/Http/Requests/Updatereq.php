<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Updatereq extends FormRequest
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
            'nisn' => 'nullable|digits:10|unique:users,nisn',
            'email'=>'nullable|email|unique:users,email',
            'name'=>'nullable',
            'password'=>[
                'nullable',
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
            'nisn.digits'=>'Format Nisn tidak valid',
            'nisn.unique'=>'NISN sudah terdaftar',

            'email.email'=>'Format email tidak valid',
            'email.unique'=>'Email sudah terdaftar',

            'password.min'=>'Password harus terdiri minimal 8 karakter',
            'password.regex'=>[
                "Password harus mengandung huruf besar dan kecil",
                "Password harus mengandung simbol"
            ],
            'password.confrimed'=> 'Konfirmasi password tidak sesuai'
        ];
    }
}
