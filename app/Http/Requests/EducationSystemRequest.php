<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EducationSystemRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->isMethod('put') ? $this->updateRules() : $this->storeRules();
    }

    protected function storeRules(): array
    {
        return [
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
        ];
    }

    protected function updateRules(): array
    {
        return $this->storeRules();
    }

    public function messages(): array
    {
        return [
            'name.ar.required' => trns('The Arabic name field is required.'),
            'name.ar.string' => trns('The Arabic name must be a string.'),
            'name.ar.max' => trns('The Arabic name may not be greater than 255 characters.'),

            'name.en.required' => trns('The English name field is required.'),
            'name.en.string' => trns('The English name must be a string.'),
            'name.en.max' => trns('The English name may not be greater than 255 characters.'),

            'country_id.required' => trns('The country field is required.'),
            'country_id.exists' => trns('The selected country is invalid.'),
        ];
    }
}
