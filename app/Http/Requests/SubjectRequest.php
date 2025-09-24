<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubjectRequest extends FormRequest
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
            'education_level_id' => 'required|exists:education_levels,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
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

            'education_level_id.required' => trns('The education level field is required.'),
            'education_level_id.exists' => trns('The selected education level is invalid.'),

            'image.image' => trns('The file must be an image.'),
            'image.mimes' => trns('The image must be a file of type: jpeg, png, jpg, gif, svg.'),
            'image.max' => trns('The image may not be greater than 2048 kilobytes.'),
        ];
    }
}
