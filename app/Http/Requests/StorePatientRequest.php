<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'cns' => [
                'required',
                'string',
                'regex:/^[0-9]{15}$/',
                'unique:patients,cns',
            ],

            'cpf' => [
                'nullable',
                'string',
                'regex:/^[0-9]{11}$/',
                'unique:patients,cpf',
            ],

            'birth_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'reference_unit_id' => [
                'nullable',
                'integer',
                'exists:health_units,id',
            ],

            'confirm_duplicate' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do paciente.',
            'name.max' => 'O nome deve ter até 150 caracteres.',

            'cns.required' => 'Informe o Cartão Nacional de Saúde.',
            'cns.regex' => 'O CNS deve conter exatamente 15 números.',
            'cns.unique' => 'Este CNS já está cadastrado.',

            'cpf.regex' => 'O CPF deve conter exatamente 11 números.',
            'cpf.unique' => 'Este CPF já está cadastrado.',

            'birth_date.required' => 'Informe a data de nascimento.',
            'birth_date.date_format' => 'Informe uma data válida.',
            'birth_date.before_or_equal' => 'A data de nascimento não pode ser futura.',

            'reference_unit_id.exists' => 'A unidade de saúde informada não existe.',

            'confirm_duplicate.boolean' => 'Confirmação de duplicidade inválida.',
        ];
    }
}