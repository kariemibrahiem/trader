<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EducationLevelRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->isMethod('put') ? $this->update() : $this->store();
    }

    protected function store(): array
    {
        return [
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'education_system_id' => 'required|exists:education_systems,id',
        ];
    }

    protected function update(): array
    {
        return $this->store();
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

            'description.ar.string' => trns('The Arabic description must be a string.'),
            'description.en.string' => trns('The English description must be a string.'),

            'education_system_id.required' => trns('The education system field is required.'),
            'education_system_id.exists' => trns('The selected education system is invalid.'),
        ];
    }
}
