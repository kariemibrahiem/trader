<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LessonRequest extends FormRequest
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
            'teacher_id' => 'required|exists:teachers,id',
            'price' => 'required|numeric|min:0',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ];
    }

    protected function update(): array
    {
        return [
            'teacher_id' => 'sometimes|required|exists:teachers,id',
            'price' => 'sometimes|required|numeric|min:0',
            'title.ar' => 'sometimes|required|string|max:255',
            'title.en' => 'sometimes|required|string|max:255',
            'description.ar' => 'sometimes|nullable|string',
            'description.en' => 'sometimes|nullable|string',
            'logo' => 'sometimes|nullable|image|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'teacher_id.required' => trns('The teacher is required.'),
            'teacher_id.exists' => trns('The selected teacher does not exist.'),
            'price.required' => trns('The price is required.'),
            'price.numeric' => trns('The price must be a number.'),
            'price.min' => trns('The price must be at least 0.'),
            'title.ar.required' => trns('The Arabic title is required.'),
            'title.en.required' => trns('The English title is required.'),
            'title.ar.max' => trns('The Arabic title may not be greater than 255 characters.'),
            'title.en.max' => trns('The English title may not be greater than 255 characters.'),
            'description.ar.string' => trns('The Arabic description must be a string.'),
            'description.en.string' => trns('The English description must be a string.'),
            'logo.image' => trns('The logo must be an image.'),
            'logo.max' => trns('The logo may not be greater than 2048 kilobytes.'),
        ];
    }
}
