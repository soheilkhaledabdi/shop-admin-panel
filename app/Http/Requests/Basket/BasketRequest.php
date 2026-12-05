<?php

namespace App\Http\Requests\Basket;

use App\Traits\FailValidation;
use Illuminate\Foundation\Http\FormRequest;

class BasketRequest extends FormRequest
{
    use FailValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product' => ['required', 'exists:products,id'],
            'count' => ['required', 'numeric', 'min:1'],
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
        ];
    }
}
