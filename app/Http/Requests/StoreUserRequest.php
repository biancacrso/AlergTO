<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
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

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'max:72',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],

            'role' => [
                'required',
                'in:admin,health_professional',
            ],

            'health_unit_id' => [
                'required',
                'integer',
                'exists:health_units,id',
            ],

            'professional_registry' => [
                'nullable',
                'string',
                'max:30',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do usuário.',
            'name.max' => 'O nome deve ter até 150 caracteres.',

            'email.required' => 'Informe o e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',

            'password.required' => 'Informe a senha.',
            'password.confirmed' => 'As senhas não coincidem.',
            'password.min' => 'A senha deve ter pelo menos 12 caracteres.',
            'password.max' => 'A senha deve ter até 72 caracteres.',

            'role.required' => 'Selecione o perfil de acesso.',
            'role.in' => 'O perfil informado é inválido.',

            'health_unit_id.required' => 'Selecione a unidade de saúde.',
            'health_unit_id.exists' => 'A unidade informada não existe.',

            'professional_registry.max' => 'O registro profissional deve ter até 30 caracteres.',
        ];
    }
}