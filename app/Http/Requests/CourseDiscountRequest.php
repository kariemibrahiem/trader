<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseDiscountRequest extends FormRequest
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
            'discount_value' => 'required|numeric|min:0|max:100',
            "title.ar" => "required|string|max:255",
            "title.en" => "required|string|max:255",
        ];
    }

    protected function update(): array
    {
        return [
            'discount_value' => 'required|numeric|min:0|max:100',
            "title.ar" => "required|string|max:255",
            "title.en" => "required|string|max:255",
        ];
    }

    public function messages()
    {
        return [
            'title.ar.required' => trns('The Arabic title field is required.'),
            'title.en.required' => trns('The English title field is required.'),
            
            'discount_value.required' => trns('The discount value field is required.'),
            'discount_value.numeric' => trns('The discount value must be a number.'),
            'discount_value.min' => trns('The discount value must be at least 0.'),
            'discount_value.max' => trns('The discount value may not be greater than 100.'),
        ];
    }
}