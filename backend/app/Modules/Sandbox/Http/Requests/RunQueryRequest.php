<?php

namespace App\Modules\Sandbox\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RunQueryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'query' => ['required', 'string', 'max:10000'],
        ];
    }
}
