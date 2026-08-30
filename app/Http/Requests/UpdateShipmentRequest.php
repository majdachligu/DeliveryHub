<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tracking_number' => [
                'required',
                Rule::unique('shipments', 'tracking_number')
                    ->ignore($this->route('shipment')->id),
            ],

            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:20',

            'receiver_name' => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:20',

            'pickup_address' => 'required|string',
            'delivery_address' => 'required|string',

            'price' => 'required|numeric|min:0',

            'status' => 'required|in:pending,assigned,in_transit,delivered,cancelled',

            'assigned_to' => 'nullable|exists:users,id',
        ];
    }
}