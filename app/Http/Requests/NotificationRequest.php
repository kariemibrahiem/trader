<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'model' => 'required|string|min:1',
            'model_ids' => 'required|array|min:1',
            'model_ids.*' => 'required|integer|distinct',
        ];
    }

    protected function update(): array
    {
        return $this->store(); // Same rules for update
    }

    public function messages()
    {
        return [
            'model.required' => trns('Please select at least one model.'),
            'model_ids.required' => trns('Please select at least one model instance.'),
            'model_ids.*.distinct' => trns('Duplicate model instances are not allowed.'),
        ];
    }
}
