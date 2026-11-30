<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => __('messages.validation.contact.name_required'),
            'name.max'         => __('messages.validation.contact.name_max'),
            'email.required'   => __('messages.validation.contact.email_required'),
            'email.email'      => __('messages.validation.contact.email_invalid'),
            'message.required' => __('messages.validation.contact.message_required'),
            'message.max'      => __('messages.validation.contact.message_max'),
        ];
    }
}
