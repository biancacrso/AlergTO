<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Substance;

class StoreSubstanceRequest extends FormRequest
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
                'bail',
                'required',
                'string',
                'max:150',

                function ($attribute, $value, $fail) {

                    $query = Substance::withTrashed()
                        ->whereRaw('LOWER(name) = LOWER(?)', [
                            $value,
                        ]);

                    $substance = $this->route('substance');

                    if ($substance instanceof Substance) {
                        $query->where('id', '!=', $substance->id);
                    }

                    if ($query->exists()) {
                        $fail('Esta substância já está cadastrada, podendo estar ativa ou inativada.');
                    }
                },
            ],

            'category' => [
                'required',
                'in:medication,food,environmental,latex,other',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome da substância.',
            'name.string' => 'O nome deve ser um texto.',
            'name.max' => 'O nome deve ter até 150 caracteres.',

            'category.required' => 'Selecione a categoria.',
            'category.in' => 'A categoria informada é inválida.',

            'description.string' => 'A descrição deve ser um texto.',
            'description.max' => 'A descrição deve ter até 2000 caracteres.',
        ];
    }
}