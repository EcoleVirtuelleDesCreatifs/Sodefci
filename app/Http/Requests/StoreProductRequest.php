<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nameProduit'   => 'required|string|max:255',
            'emailProduit'  => 'required|email|max:255',
            'quantite'      => 'required|integer|min:1|max:1000000',
            // Le champ est de type "tel" avec le format +225 XX XX XX XX XX
            'numberProduit' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 .\-()]{8,30}$/'],
            'produit'       => 'required|string|max:255',
        ];
    }

    public function attributes()
    {
        return [
            'nameProduit'   => 'nom',
            'emailProduit'  => 'adresse e-mail',
            'quantite'      => 'quantité',
            'numberProduit' => 'numéro de téléphone',
            'produit'       => 'produit',
        ];
    }

    public function messages()
    {
        return [
            'numberProduit.regex' => 'Le numéro de téléphone n\'est pas valide (ex. +225 07 00 00 00 00).',
        ];
    }
}
