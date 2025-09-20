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
        if ($this->isMethod('put')) {
            return $this->update();
        } else {
            return $this->store();
        }
    }

    protected function store(): array
    {
        return [
            'teacher_id' => 'required|exists:teachers,id',
            'price' => 'required|numeric|min:0',
            'title' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
        ];
    }

    protected function update(): array
    {
        return [
            'teacher_id' => 'sometimes|required|exists:teachers,id',
            'price' => 'sometimes|required|numeric|min:0',
            'title' => 'sometimes|required|string|max:255',
            'logo' => 'sometimes|nullable|image|max:2048',
            'description' => 'sometimes|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'teacher_id.required' => trns('The teacher_id is required.'),
            'teacher_id.exists' => trns('The selected teacher_id does not exist.'),
            'price.required' => trns('The price is required.'),
            'price.numeric' => trns('The price must be a number.'),
            'price.min' => trns('The price must be at least 0.'),
            'title.required' => trns('The title is required.'),
            'title.string' => trns('The title must be a string.'),
            'title.max' => trns('The title may not be greater than 255 characters.'),
            'logo.image' => trns('The logo must be an image.'),
            'logo.max' => trns('The logo may not be greater than 2048 kilobytes.'),
            'description.string' => trns('The description must be a string.'),
        ];
    }
}