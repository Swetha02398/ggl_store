<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Shared\BaseRequest;

class UpdateCategoryRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'name_ta' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:categories,id', 'different:id'],
            'description' => ['nullable', 'string'],
            'description_ta' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
