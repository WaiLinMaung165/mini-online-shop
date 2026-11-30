<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Messages\ProductValidationMessages;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $product = $this->route('product');
        $productId = is_object($product) ? $product->id : $product;

        return [
            'category_id'    => ['required', 'integer', 'exists:categories,id'],
            'name'           => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'name')->ignore($productId),
            ],
            'gender'         => ['required', Rule::in(['men', 'women', 'unisex'])],
            'price'          => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'image'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'description'    => ['nullable', 'string'],
        ];
    }
    public function messages(): array
    {
        return ProductValidationMessages::get();
    }
}
