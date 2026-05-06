<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Submitreq extends FormRequest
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
            'matematika'=>'required|numeric|min:0|max:100',
            'bahasa_indonesia'=>'required|numeric|min:0|max:100',
            'bahasa_inggris'=>'required|numeric|min:0|max:100',
        ];
    }
    public function messages()
    {
        return [
            'matematika.required'=>'Nilai Matematika harus diisi.',
            'matemtika.numeric'=>'Format Nilai matematika tidak valid.',
            'matematika.min'=>'Nilai Matematika minimal 0.',
            'matematika.max'=>'Nilai matematika maksimal 100.',

            'bahasa_indonesia.required'=>'Nilai Bahasa Indonesia harus diisi.',
            'bahasa_indonesianumeric'=>'Format Nilai Bahasa Indonesia tidak valid.',
            'bahasa_indonesia.min'=>'Nilai Bahasa Indonesia minimal 0.',
            'bahasa_indonesia.max'=>'Nilai Bahasa Indonesia maksimal 100.',

            'bahasa_inggris.required'=>'Nilai Bahasa Inggris harus diisi.',
            'bahasa_inggrisnumeric'=>'Format Nilai Bahasa Inggris tidak valid.',
            'bahasa_inggris.min'=>'Nilai Bahasa Inggris minimal 0.',
            'bahasa_inggris.max'=>'Nilai Bahasa Inggris maksimal 100.'
        ];
    }
}
