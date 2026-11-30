<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Shared\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        if (empty($this->mrp) && !empty($this->selling_price)) {
            $this->merge(['mrp' => $this->selling_price]);
        } elseif (empty($this->selling_price) && !empty($this->mrp)) {
            $this->merge(['selling_price' => $this->mrp]);
        } elseif (empty($this->mrp) && empty($this->selling_price) && !empty($this->variants)) {
            $firstPrice = $this->variants[0]['price'] ?? null;
            $firstCompare = $this->variants[0]['compare_price'] ?? null;
            if ($firstPrice) {
                $this->merge([
                    'selling_price' => $firstPrice,
                    'mrp' => $firstCompare ?: $firstPrice,
                ]);
            }
        }
    }

    public function rules(): array
    {
        $productId = $this->route('id') ?? $this->route('product');

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'name_ta' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'short_description_ta' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'description_ta' => ['nullable', 'string'],
            'ingredients' => ['nullable', 'string'],
            'ingredients_ta' => ['nullable', 'string'],
            'shelf_life' => ['nullable', 'string', 'max:100'],
            'hsn_code' => ['nullable', 'string', 'max:50'],
            'mrp' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'sku' => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($productId)],
            'status' => ['required', 'in:active,draft,inactive'],
            'is_featured' => ['nullable', 'boolean'],
            'is_new' => ['nullable', 'boolean'],
            'is_best_seller' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_title_ta' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_description_ta' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            
            // Image uploads
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:3072'],
            
            // Variants
            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.label' => ['required', 'string', 'max:100'],
            'variants.*.label_ta' => ['nullable', 'string', 'max:100'],
            'variants.*.sku' => ['nullable', 'string', 'max:100'],
            'variants.*.compare_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.price' => ['required', 'numeric', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
            'variants.*.is_default' => ['nullable'],
        ];
    }
}
