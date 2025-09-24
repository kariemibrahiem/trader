<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubCategoryRequest extends FormRequest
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
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'name.ar' => 'sometimes|required|string|max:255',
            'name.en' => 'sometimes|required|string|max:255',
            'description.ar' => 'sometimes|nullable|string',
            'description.en' => 'sometimes|nullable|string',
            'category_id' => 'sometimes|required|exists:categories,id',
            'image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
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

            'category_id.required' => trns('The category field is required.'),
            'category_id.exists' => trns('The selected category is invalid.'),

            'image.image' => trns('The file must be an image.'),
            'image.mimes' => trns('The image must be a file of type: jpeg, png, jpg, gif, svg.'),
            'image.max' => trns('The image may not be greater than 2048 kilobytes.'),
        ];
    }
}
