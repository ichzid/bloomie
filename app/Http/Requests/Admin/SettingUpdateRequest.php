<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shop' => ['required', 'array'],
            'shop.name' => ['required', 'string', 'max:255'],
            'shop.tagline' => ['nullable', 'string', 'max:255'],
            'shop.whatsapp_number' => ['required', 'string', 'max:30'],
            'shop.address' => ['nullable', 'string'],
            'shop.instagram' => ['nullable', 'string', 'max:255'],
            'shop.facebook' => ['nullable', 'string', 'max:255'],
        ];
    }
}
