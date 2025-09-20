<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CountryRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:countries,name',
            'code' => 'required|string|max:10|unique:countries,code',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'required|string|max:255|unique:countries,name,' . $this->route('country')->id,
            'code' => 'required|string|max:10|unique:countries,code,' . $this->route('country')->id,

        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('The name field is required.'),
            'name.unique' => trns('The name has already been taken.'),
            'code.required' => trns('The code field is required.'),
            'code.unique' => trns('The code has already been taken.'),
        ];
    }
}