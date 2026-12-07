<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHealthUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin'
            && $this->user()?->is_active === true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'type' => [
                'required',
                'in:hospital,ubs,upa,other',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome da unidade.',
            'name.string' => 'O nome deve ser um texto.',
            'name.max' => 'O nome deve ter até 150 caracteres.',

            'type.required' => 'Selecione o tipo da unidade.',
            'type.in' => 'O tipo de unidade informado é inválido.',

            'city.required' => 'Informe o município.',
            'city.string' => 'O município deve ser um texto.',
            'city.max' => 'O município deve ter até 100 caracteres.',
        ];
    }
}