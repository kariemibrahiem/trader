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
        if ($this->isMethod('put')) {
            return $this->update();
        } else {
            return $this->store();
        }
    }

    protected function store(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'education_system_id' => 'required|exists:education_systems,id',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'education_system_id' => 'required|exists:education_systems,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('The name field is required.'),
            'name.string' => trns('The name must be a string.'),
            'name.max' => trns('The name may not be greater than 255 characters.'),
            'description.string' => trns('The description must be a string.'),
            'education_system_id.required' => trns('The education system field is required.'),
            'education_system_id.exists' => trns('The selected education system is invalid.'),
        ];
    }
}