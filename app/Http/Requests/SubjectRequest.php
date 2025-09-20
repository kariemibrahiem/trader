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
            'education_level_id' => 'required|exists:education_levels,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'required|string|max:255',
            'education_level_id' => 'required|exists:education_levels,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('The name field is required.'),
            'name.string' => trns('The name must be a string.'),
            'name.max' => trns('The name may not be greater than 255 characters.'),
            'education_level_id.required' => trns('The education level field is required.'),
            'education_level_id.exists' => trns('The selected education level is invalid.'),
            'image.image' => trns('The file must be an image.'),
            'image.mimes' => trns('The image must be a file of type: jpeg, png, jpg, gif, svg.'),
            'image.max' => trns('The image may not be greater than 2048 kilobytes.'),
        ];
    }
}