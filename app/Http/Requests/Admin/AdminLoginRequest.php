<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Shared\BaseRequest;

class AdminLoginRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
