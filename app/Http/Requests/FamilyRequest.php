<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\GenderTypesEnums;

class FamilyRequest extends FormRequest
{
    public function authorize()
    {
        return true; // allow all users, change if needed
    }

    public function rules()
    {
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return $this->update();
        }

        return $this->store();
    }

    protected function store(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:familes,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'gender' => ['required', Rule::in(array_column(GenderTypesEnums::cases(), 'value'))],
            'education_level_id' => 'required|exists:education_levels,id',
            'description' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    protected function update(): array
    {
        $familyId = $this->route('family'); // assumes route param name is 'family'

        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('familes','email')->ignore($familyId)],
            'password' => 'nullable|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'gender' => ['required', Rule::in(array_column(GenderTypesEnums::cases(), 'value'))],
            'education_level_id' => 'required|exists:education_levels,id',
            'description' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('The name field is required.'),
            'email.required' => trns('The email field is required.'),
            'email.email' => trns('The email must be a valid email address.'),
            'email.unique' => trns('The email has already been taken.'),
            'password.required' => trns('The password field is required.'),
            'password.min' => trns('The password must be at least 6 characters.'),
            'password.confirmed' => trns('The password confirmation does not match.'),
            'phone.max' => trns('The phone may not be greater than 20 characters.'),
            'gender.required' => trns('The gender field is required.'),
            'education_level_id.required' => trns('The education level field is required.'),
            'education_level_id.exists' => trns('The selected education level is invalid.'),
            'profile_image.image' => trns('The profile image must be an image.'),
            'profile_image.mimes' => trns('The profile image must be a file of type: jpeg, png, jpg, gif, webp.'),
            'profile_image.max' => trns('The profile image may not be greater than 2048 kilobytes.'),
        ];
    }
}
