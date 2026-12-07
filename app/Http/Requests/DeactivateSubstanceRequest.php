<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeactivateSubstanceRequest extends FormRequest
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
            'deletion_reason' => [
                'required',
                'string',
                'max:1000',
            ],

            'confirmation' => [
                'required',
                'accepted',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'deletion_reason.required' => 'Informe o motivo da inativação.',
            'deletion_reason.max' => 'O motivo deve ter até 1000 caracteres.',

            'confirmation.required' => 'Confirme a inativação da substância.',
            'confirmation.accepted' => 'É necessário confirmar a inativação.',
        ];
    }
}