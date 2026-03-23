<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category' => ['nullable', 'string', Rule::exists('categories', 'slug')],
            'sort' => ['nullable', 'string', Rule::in([
                'latest',
                'price_asc',
                'price_desc',
                'name_asc',
                'name_desc',
            ])],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
