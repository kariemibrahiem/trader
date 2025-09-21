<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return $this->updateRules();
        }

        return $this->storeRules();
    }

    /**
     * Validation rules for storing a user.
     */
    protected function storeRules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    /**
     * Validation rules for updating a user.
     */
    protected function updateRules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $this->route('user'),
            'password' => 'nullable|min:8|confirmed',
            'status'   => 'nullable|boolean',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required'     => trns('Name is required.'),
            'name.string'       => trns('Name must be a string.'),
            'name.max'          => trns('Name may not be greater than 255 characters.'),
            'email.required'    => trns('Email is required.'),
            'email.email'       => trns('Email must be a valid email address.'),
            'email.unique'      => trns('Email has already been taken.'),
            'password.required' => trns('Password is required.'),
            'password.min'      => trns('Password must be at least 8 characters.'),
            'password.confirmed'=> trns('Password confirmation does not match.'),
            'status.boolean'    => trns('Status must be true or false.'),
            'image.image'       => trns('Image must be an image file.'),
            'image.mimes'       => trns('Image must be a file of type: jpeg, png, jpg, webp.'),
            'image.max'         => trns('Image may not be greater than 2048 kilobytes.'),
        ];
    }
}
