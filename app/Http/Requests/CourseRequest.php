<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'image' => 'required|image|max:2048',
            'price' => 'required|numeric|min:0',
            'teacher_id' => 'required|exists:users,id',
            'level' => ['required', Rule::in(\App\Enums\CourseLevelsEnums::cases())],
        ];
    }

    protected function update(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'image' => 'nullable|image|max:2048',
            'price' => 'required|numeric|min:0',
            'teacher_id' => 'required|exists:users,id',
            'level' => 'required|string|max:255,exists:table,column',
            'level' => ['required', Rule::in(\App\Enums\CourseLevelsEnums::cases())],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => trns('The title is required.'),
            'description.required' => trns('The description is required.'),
            'sub_category_id.required' => trns('The sub category is required.'),
            'image.required' => trns('The image is required.'),
            'price.required' => trns('The price is required.'),
            'teacher_id.required' => trns('The teacher is required.'),
            'level.required' => trns('The level is required.'),
        ];
    }
}