<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDevisRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // Pas de règle "unique" : un même client peut demander plusieurs devis.
        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'profil'  => 'required|string|in:Je suis une entreprise,Je suis un particulier',
            'number'  => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 .\-()]{8,30}$/'],
            'message' => 'required|string|max:5000',
        ];
    }

    public function attributes()
    {
        return [
            'name'    => 'nom',
            'email'   => 'adresse e-mail',
            'profil'  => 'profil',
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
