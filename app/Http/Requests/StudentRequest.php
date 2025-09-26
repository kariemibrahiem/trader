<?php

namespace App\Http\Requests;

use App\Enums\GenderTypesEnums;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StudentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return $this->update();
        } else {
            return $this->store();
        }
    }

    protected function store(): array
    {
        return [
            'name.ar'   => 'required|string|max:255',
            'name.en'   => 'required|string|max:255',
            'email'     => 'required|email|unique:students,email',
            'password'  => 'required|string|min:8|confirmed',
            'phone'     => 'required|string|max:20|unique:students,phone',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'education_level_id' => 'required|exists:education_levels,id',
            'address'   => 'nullable|string|max:255',
            'gender' => ['required', new Enum(GenderTypesEnums::class)],
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    protected function update(): array
    {
        $studentId = $this->route('student'); // لو بتبعت student في route

        return [
            'name.ar'   => 'sometimes|required|string|max:255',
            'name.en'   => 'sometimes|required|string|max:255',
            'email'     => 'sometimes|required|email|unique:students,email,' . $studentId,
            'password'  => 'nullable|string|min:8|confirmed',
            'phone'     => 'sometimes|required|string|max:20|unique:students,phone,' . $studentId,
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'education_level_id' => 'sometimes|required|exists:education_levels,id',
            'address'   => 'nullable|string|max:255',
            'gender'    => ['sometimes', new Enum(GenderTypesEnums::class)],
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => trns('validation.required', ['attribute' => trns('validation.attributes.name_ar')]),
            'name.en.required' => trns('validation.required', ['attribute' => trns('validation.attributes.name_en')]),
            'email.required' => trns('validation.required', ['attribute' => trns('validation.attributes.email')]),
            'email.email' => trns('validation.email', ['attribute' => trns('validation.attributes.email')]),
            'email.unique' => trns('validation.unique', ['attribute' => trns('validation.attributes.email')]),
            'password.required' => trns('validation.required', ['attribute' => trns('validation.attributes.password')]),
            'password.min' => trns('validation.min.string', ['attribute' => trns('validation.attributes.password'), 'min' => 8]),
            'password.confirmed' => trns('validation.confirmed', ['attribute' => trns('validation.attributes.password')]),
            'phone.required' => trns('validation.required', ['attribute' => trns('validation.attributes.phone')]),
            'phone.unique' => trns('validation.unique', ['attribute' => trns('validation.attributes.phone')]),
            'education_level_id.required' => trns('validation.required', ['attribute' => trns('validation.attributes.education_level')]),
            'education_level_id.exists' => trns('validation.exists', ['attribute' => trns('validation.attributes.education_level')]),
        ];
    }
}