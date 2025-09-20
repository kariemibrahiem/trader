<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('The category name is required.'),
            'name.string' => trns('The category name must be a string.'),
            'name.max' => trns('The category name may not be greater than 255 characters.'),
            'description.string' => trns('The description must be a string.'),
            'image.image' => trns('The file must be an image.'),
            'image.mimes' => trns('The image must be a file of type: jpeg, png, jpg, gif, svg.'),
            'image.max' => trns('The image may not be greater than 2048 kilobytes.'),
        ];
    }
}