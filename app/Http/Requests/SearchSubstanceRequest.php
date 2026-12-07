<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchSubstanceRequest extends FormRequest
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

            'category' => [
                'nullable',
                'in:medication,food,environmental,latex,other',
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
            'category.in' => 'A categoria informada é inválida.',
            'page.integer' => 'Página inválida.',
            'page.min' => 'Página inválida.',
        ];
    }
}