<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Shared\BaseRequest;

class UpdateStockRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'variant_id' => ['required', 'exists:product_variants,id'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }
}
