<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductBadge;
use App\Enums\ProductVariantType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('id');

        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($productId)],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'badge' => ['nullable', Rule::in(array_map(fn (ProductBadge $badge) => $badge->value, ProductBadge::cases()))],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
            'replace_images' => ['nullable', 'boolean'],
            'variants' => ['nullable', 'array'],
            'variants.*.type' => ['required_with:variants', Rule::in(array_map(fn (ProductVariantType $type) => $type->value, ProductVariantType::cases()))],
            'variants.*.value' => ['required_with:variants', 'string', 'max:255'],
            'variants.*.price_modifier' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
