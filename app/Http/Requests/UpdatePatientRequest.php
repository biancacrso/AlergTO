<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdatePatientRequest extends StorePatientRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['cns'] = [
            'required',
            'string',
            'regex:/^[0-9]{15}$/',
            Rule::unique('patients', 'cns')
                ->ignore($this->route('patient')),
        ];

        $rules['cpf'] = [
            'nullable',
            'string',
            'regex:/^[0-9]{11}$/',
            Rule::unique('patients', 'cpf')
                ->ignore($this->route('patient')),
        ];

        return $rules;
    }
}