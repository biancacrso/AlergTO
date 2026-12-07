<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchAuditLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin'
            && $this->user()?->is_active === true;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'patient_id' => [
                'nullable',
                'integer',
                'exists:patients,id',
            ],

            'action' => [
                'nullable',
                'in:viewed,created,updated,deactivated',
            ],

            'start_date' => [
                'nullable',
                'required_with:end_date',
                'date_format:Y-m-d',
            ],

            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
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
            'user_id.exists' => 'O usuário informado não existe.',

            'patient_id.exists' => 'O paciente informado não existe.',

            'action.in' => 'A ação informada é inválida.',

            'start_date.required_with' => 'Informe a data inicial.',
            'start_date.date_format' => 'Informe uma data inicial válida.',

            'end_date.date_format' => 'Informe uma data final válida.',
            'end_date.after_or_equal' => 'A data final não pode ser anterior à data inicial.',

            'page.integer' => 'Página inválida.',
            'page.min' => 'Página inválida.',
        ];
    }
}