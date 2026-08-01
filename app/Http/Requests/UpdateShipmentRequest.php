<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sender_name' => 'required|string|max:255',
            'receiver_name' => 'required|string|max:255',

            'price' => 'required|numeric|min:0',

            'status' => 'required|in:pending,assigned,in_transit,delivered,cancelled',
        ];
    }
}