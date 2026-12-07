<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAllergyStatusRequest extends FormRequest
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
            'allergy_status' => [
                'required',
                'in:unknown,no_known_allergies,not_investigated',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'allergy_status.required' => 'Selecione o estado do histórico de alergias.',
            'allergy_status.in' => 'O estado informado é inválido.',
        ];
    }
}