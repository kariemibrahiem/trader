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
            'country_id' => 'required|exists:countries,id',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('The name field is required.'),
            'name.string' => trns('The name must be a string.'),
            'name.max' => trns('The name may not be greater than 255 characters.'),
            'country_id.required' => trns('The country field is required.'),
            'country_id.exists' => trns('The selected country is invalid.'),
        ];
    }
}