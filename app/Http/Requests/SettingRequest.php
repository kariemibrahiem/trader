<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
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
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico|max:2048',
            'site_name' => 'nullable|string|max:255',
            'vat_value' => 'required|integer|min:0',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'max_capital' => 'nullable|integer|min:0',
            'min_capital' => 'nullable|integer|min:0',
            'min_grid' => 'nullable|integer|min:0',
            'max_grid' => 'nullable|integer|min:0',
            'min_sprade' => 'nullable|integer|min:0',
            'max_sprade' => 'nullable|integer|min:0',
            'bot_api' => 'nullable|string|max:255',
            'lat' => 'nullable|string|max:50',
            'long' => 'nullable|string|max:50',
        ];
    }

    protected function update(): array
    {
        return [
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico|max:2048',
            'site_name' => 'nullable|string|max:255',
            'vat_value' => 'required|integer|min:0',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'max_capital' => 'nullable|integer|min:0',
            'min_capital' => 'nullable|integer|min:0',
            'min_grid' => 'nullable|integer|min:0',
            'max_grid' => 'nullable|integer|min:0',
            'min_sprade' => 'nullable|integer|min:0',
            'max_sprade' => 'nullable|integer|min:0',
            'bot_api' => 'nullable|string|max:255',
            'lat' => 'nullable|string|max:50',
            'long' => 'nullable|string|max:50',
        ];
    }
}