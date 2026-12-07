<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAllergyRecordRequest extends FormRequest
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
            'substance_id' => [
                'required',
                'integer',
                Rule::exists('substances', 'id')
                    ->whereNull('deleted_at'),
            ],

            'reaction_type' => [
                'required',
                'in:allergy,intolerance,other_adverse_reaction',
            ],

            'manifestations' => [
                'required',
                'string',
                'max:3000',
            ],

            'severity' => [
                'required',
                'in:mild,moderate,severe,unknown',
            ],

            'confirmation' => [
                'required',
                'in:confirmed,suspected,unconfirmed',
            ],

            'source' => [
                'required',
                'in:patient,family,clinical_document',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'substance_id.required' => 'Selecione a substância.',
            'substance_id.exists' => 'A substância não existe ou está inativada.',

            'reaction_type.required' => 'Selecione o tipo de reação.',
            'reaction_type.in' => 'O tipo de reação informado é inválido.',

            'manifestations.required' => 'Informe as manifestações clínicas.',
            'manifestations.max' => 'As manifestações devem ter até 3000 caracteres.',

            'severity.required' => 'Selecione a gravidade.',
            'severity.in' => 'A gravidade informada é inválida.',

            'confirmation.required' => 'Informe o nível de confirmação.',
            'confirmation.in' => 'O nível de confirmação é inválido.',

            'source.required' => 'Informe a fonte da informação.',
            'source.in' => 'A fonte informada é inválida.',

            'notes.max' => 'As observações devem ter até 3000 caracteres.',
        ];
    }
}