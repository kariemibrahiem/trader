<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\CourseLevelsEnums;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->isMethod('put') ? $this->update() : $this->store();
    }

    protected function store(): array
    {
        return [
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'teacher_id' => 'required|exists:teachers,id',
            'level' => ['required', Rule::in(array_column(CourseLevelsEnums::cases(), 'value'))],
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'discount_id' => 'nullable|exists:course_discounts,id',
        ];
    }

    protected function update(): array
    {
        return [
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'teacher_id' => 'required|exists:teachers,id',
            'level' => ['required', Rule::in(array_column(CourseLevelsEnums::cases(), 'value'))],
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'discount_id' => 'nullable|exists:course_discounts,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.ar.required' => trns('The title (Arabic) is required.'),
            'title.en.required' => trns('The title (English) is required.'),
            'title.ar.string' => trns('The title (Arabic) must be a string.'),
            'title.en.string' => trns('The title (English) must be a string.'),
            'title.ar.max' => trns('The title (Arabic) may not be greater than 255 characters.'),
            'title.en.max' => trns('The title (English) may not be greater than 255 characters.'),

            'description.ar.string' => trns('The description (Arabic) must be a string.'),
            'description.en.string' => trns('The description (English) must be a string.'),
            'description.ar.max' => trns('The description (Arabic) may not be greater than 1000 characters.'),
            'description.en.max' => trns('The description (English) may not be greater than 1000 characters.'),

            'sub_category_id.required' => trns('The sub category is required.'),
            'sub_category_id.exists' => trns('The selected sub category is invalid.'),

            'teacher_id.required' => trns('The teacher is required.'),
            'teacher_id.exists' => trns('The selected teacher is invalid.'),

            'level.required' => trns('The level is required.'),
            'level.in' => trns('The selected level is invalid.'),

            'price.required' => trns('The price is required.'),
            'price.numeric' => trns('The price must be a number.'),
            'price.min' => trns('The price must be at least 0.'),

            'image.required' => trns('The image is required.'),
            'image.image' => trns('The file must be an image.'),
            'image.mimes' => trns('The image must be a file of type: jpeg, png, jpg, gif, svg.'),
            'image.max' => trns('The image may not be greater than 2048 kilobytes.'),
            'discount_id.exists' => trns('The selected discount is invalid.'),
        ];
    }
}
