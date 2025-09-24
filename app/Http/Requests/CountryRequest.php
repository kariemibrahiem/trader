<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CountryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->isMethod('put') ? $this->update() : $this->store();
    }

    protected function store(): array
    {
        return [
            'name.ar' => [
                'required',
                'string',
                'max:255',
            ],
            'name.en' => [
                'required',
                'string',
                'max:255',
            ],
        
        ];
    }

    protected function update(): array
    {

        return [
            'name.ar' => [
                'required',
                'string',
                'max:255',
            ],
            'name.en' => [
                'required',
                'string',
                'max:255',
            ],
         
        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => trns('The Arabic name field is required.'),
            'name.ar.unique'   => trns('The Arabic name has already been taken.'),
            'name.en.required' => trns('The English name field is required.'),
            'name.en.unique'   => trns('The English name has already been taken.'),
            'code.required'    => trns('The code field is required.'),
            'code.unique'      => trns('The code has already been taken.'),
        ];
    }
}
