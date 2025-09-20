<?php

namespace App\Http\Requests;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return $this->update();
        }

        return $this->store();
    }

    protected function store(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:teachers,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'experince' => ['nullable', 'integer', 'min:0'],
            'gender' => ['required', Rule::in(\App\Enums\GenderTypesEnums::cases())],
            'qualification' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'education_level_id' => ['nullable', 'exists:education_levels,id'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'course_type' => ['required', Rule::in(\App\Enums\CourseTypesEnums::cases())],
        ];
    }

    protected function update(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('teachers', 'email')->ignore($this->teacher), // $this->teacher جاي من الـ route model binding
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'experince' => ['nullable', 'integer', 'min:0'],
            'gender' => ['required', Rule::in(\App\Enums\GenderTypesEnums::cases())],
            'qualification' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'education_level_id' => ['nullable', 'exists:education_levels,id'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'course_type' => ['required', Rule::in(\App\Enums\CourseTypesEnums::cases())],
        ];
    }

    
    public function messages(): array
    {
        return [
            'name.required' => trns('The name field is required.'),
            'email.required' => trns('The email field is required.'),
            'email.email' => trns('The email must be a valid email address.'),
            'email.unique' => trns('The email has already been taken.'),
            'password.required' => trns('The password field is required.'),
            'password.min' => trns('The password must be at least :min characters.', ['min' => 6]),
            'password.confirmed' => trns('The password confirmation does not match.'),
            'phone.max' => trns('The phone may not be greater than :max characters.', ['max' => 20]),
            'address.max' => trns('The address may not be greater than :max characters.', ['max' => 255]),
            'profile_image.image' => trns('The profile image must be an image file.'),
            'profile_image.mimes' => trns('The profile image must be a file of type: :values.', ['values' => 'jpg, jpeg, png']),
            'profile_image.max' => trns('The profile image may not be greater than :max kilobytes.', ['max' => 2048]),
            'experince.integer' => trns('The experience must be an integer.'),
            'experince.min' => trns('The experience must be at least :min.', ['min' => 0]),
            'gender.required' => trns('The gender field is required.'),
            'gender.in' => trns('The selected gender is invalid.'),
            'qualification.max' => trns('The qualification may not be greater than :max characters.', ['max' => 255]),
            'description.string' => trns('The description must be a string.'),
            'education_level_id.exists' => trns('The selected education level is invalid.'),
            'cv.file' => trns('The CV must be a file.'),
            'cv.mimes' => trns('The CV must be a file of type: :values.', ['values' => 'pdf, doc, docx']),
            'cv.max' => trns('The CV may not be greater than :max kilobytes.', ['max' => 5120]),
            'course_type.required' => trns('The course type field is required.'),
            'course_type.in' => trns('The selected course type is invalid.'),
        ];
    }
}
