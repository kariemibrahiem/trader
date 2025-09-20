<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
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
            'user_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => 'required|string|min:8',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            
        ];
    }

    protected function update(): array
    {
        return [
            'user_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $this->route('admin'),
            'password' => 'nullable|string|min:8',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
    
    public function messages()
    {
        return [
            'user_name.required' => trns('The user name field is required.'),
            'email.required' => trns('The email field is required.'),
            'email.email' => trns('The email must be a valid email address.'),
            'email.unique' => trns('The email has already been taken.'),
            'password.required' => trns('The password field is required.'),
            'password.min' => trns('The password must be at least :min characters.', ['min' => 8]),
            'image.image' => trns('The image must be an image file.'),
            'image.mimes' => trns('The image must be a file of type: :values.', ['values' => 'jpeg, png, jpg, gif, svg']),
            'image.max' => trns('The image may not be greater than :max kilobytes.', ['max' => 2048]),
        ];
    }
}