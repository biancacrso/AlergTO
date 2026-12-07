<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active === true
            && in_array($this->user()->role, [
                'admin',
                'health_professional',
            ], true);
    }

    public function rules(): array
    {
        return [
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'search.max' => 'A pesquisa deve ter até 150 caracteres.',
            'page.integer' => 'Página inválida.',
            'page.min' => 'Página inválida.',
        ];
    }
}