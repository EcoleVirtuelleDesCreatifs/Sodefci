<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // Pas de règle "unique" : un même prospect doit pouvoir nous recontacter.
        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'number'  => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 .\-()]{8,30}$/'],
            'message' => 'required|string|max:5000',
        ];
    }

    public function attributes()
    {
        return [
            'name'    => 'nom',
            'email'   => 'adresse e-mail',
            'number'  => 'contact',
            'message' => 'besoin',
        ];
    }

    public function messages()
    {
        return [
            'number.regex' => 'Le numéro de téléphone n\'est pas valide (ex. +225 07 00 00 00 00).',
        ];
    }
}
