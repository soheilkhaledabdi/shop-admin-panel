<?php

namespace App\Http\Requests\Search;

use App\Traits\FailValidation;
use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    use FailValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => 'nullable|string|max:255',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|gte:min_price',
            'categories_id' => 'nullable|regex:/^(\d+,)*\d+$/',
            'sort' => 'nullable|in:0,1,2,3,4,5',
            'page' => 'nullable|numeric|min:1',
            'per_page' => 'nullable|numeric|min:1|max:100',
        ];
    }
}
