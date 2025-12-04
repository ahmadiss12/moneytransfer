<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CashOutTransferRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $receiverType = $this->input('receiver_type');
        
        // If receiver is "me", we'll use authenticated user's data, so fields are optional
        // If receiver is "other", fields are required
        if ($receiverType === 'me') {
            return [
                'receiver_type' => ['required', 'string', Rule::in(['me', 'other'])],
                'amount' => ['required', 'numeric', 'min:0.01'],
                'currency' => ['required', 'string', Rule::in(['USD', 'LBP'])],
                'receiver_first_name' => ['nullable', 'string', 'max:100'],
                'receiver_last_name' => ['nullable', 'string', 'max:100'],
                'receiver_phone' => ['nullable', 'string', 'max:20'],
                'note' => ['nullable', 'string', 'max:500'],
            ];
        } else {
            return [
                'receiver_type' => ['required', 'string', Rule::in(['me', 'other'])],
                'amount' => ['required', 'numeric', 'min:0.01'],
                'currency' => ['required', 'string', Rule::in(['USD', 'LBP'])],
                'receiver_first_name' => ['required', 'string', 'max:100'],
                'receiver_last_name' => ['required', 'string', 'max:100'],
                'receiver_phone' => ['required', 'string', 'max:20'],
                'note' => ['nullable', 'string', 'max:500'],
            ];
        }
    }
}
