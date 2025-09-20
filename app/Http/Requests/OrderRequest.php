<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0',
            "paymob_order_id" => 'required|string|max:255',
            'transaction_id' => 'required|string|max:255',

        ];
    }

    protected function update(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0',
            "paymob_order_id" => 'required|string|max:255',
            'transaction_id' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'student_id.required' => trns('The student field is required'),
            'student_id.exists' => trns('The selected student is invalid'),
            'amount.required' => trns('Amount is required'),
            'amount.numeric' => trns('Amount must be a number'),
            'amount.min' => trns('Amount must be at least 0'),
            'paymob_order_id.required' => trns('Paymob Order ID is required'),
            'paymob_order_id.string' => trns('Paymob Order ID must be a string'),
            'paymob_order_id.max' => trns('Paymob Order ID may not be greater than 255 characters'),
            'transaction_id.required' => trns('Transaction ID is required'),
            'transaction_id.string' => trns('Transaction ID must be a string'),
            'transaction_id.max' => trns('Transaction ID may not be greater than 255 characters'),
        ];
    }
}