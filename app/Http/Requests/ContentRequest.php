<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->isMethod('put') ? $this->updateRules() : $this->storeRules();
    }

    protected function storeRules(): array
    {
        return [
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'contentable_type' => 'required|max:255',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'title.ar' => 'sometimes|required|string|max:255',
            'title.en' => 'sometimes|required|string|max:255',
            'description.ar' => 'sometimes|nullable|string',
            'description.en' => 'sometimes|nullable|string',
            'contentable_type' => 'sometimes|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.ar.required' => trns('The Arabic title is required.'),
            'title.en.required' => trns('The English title is required.'),
            'title.ar.string' => trns('The Arabic title must be a string.'),
            'title.en.string' => trns('The English title must be a string.'),
            'title.ar.max' => trns('The Arabic title may not be greater than 255 characters.'),
            'title.en.max' => trns('The English title may not be greater than 255 characters.'),
            'description.ar.string' => trns('The Arabic description must be a string.'),
            'description.en.string' => trns('The English description must be a string.'),
            'contentable_id.required' => trns('The related model ID is required.'),
            'contentable_type.required' => trns('The contentable type is required.'),
        ];
    }
}
