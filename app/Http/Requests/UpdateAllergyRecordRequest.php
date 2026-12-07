<?php

namespace App\Http\Requests;

class UpdateAllergyRecordRequest extends StoreAllergyRecordRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        unset($rules['substance_id']);

        return $rules;
    }
}