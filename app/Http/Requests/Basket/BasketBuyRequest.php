<?php

namespace App\Http\Requests\Basket;

use App\Traits\FailValidation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BasketBuyRequest extends FormRequest
{
    use FailValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shipping_type' => 'required|in:0,1,2,3',
            'address_id' => [
                'required',
                'integer',
                Rule::exists('addresses', 'id')->where(fn ($query) => $query->where('user_id', $this->user()->id)),
            ],
            'coupon_code' => 'nullable|string|max:50',
        ];
    }
}
