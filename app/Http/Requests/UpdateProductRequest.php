<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * 今回は認可を単純化して常に true。
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * バリデーション前に入力値を整形する。
     *
     * 更新時は指定された値だけを整形する。
     */
    protected function prepareForValidation(): void
    {
        $merged = [];

        if ($this->exists('currency')) {
            $merged['currency'] = strtoupper((string) $this->input('currency'));
        }

        if ($this->exists('is_published')) {
            $merged['is_published'] = $this->boolean('is_published');
        }

        if ($this->exists('sort_order')) {
            $merged['sort_order'] = (int) $this->input('sort_order');
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * 更新時バリデーション。
     */
    public function rules(): array
    {
        /** @var Product $product */
        $product = $this->route('product');

        return [
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'name' => ['sometimes', 'required', 'string', 'max:200'],
            'slug' => ['sometimes', 'required', 'string', 'max:220', Rule::unique('products', 'slug')->ignore($product->id)],
            'product_no' => ['sometimes', 'required', 'string', 'max:40', Rule::unique('products', 'product_no')->ignore($product->id)],
            'status' => ['sometimes', 'required', 'string', Rule::in(['draft', 'active', 'archived'])],
            'product_type' => ['sometimes', 'required', 'string', Rule::in(['physical', 'digital', 'service'])],
            'is_published' => ['sometimes', 'required', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'tax_class' => ['sometimes', 'required', 'string', 'max:30'],
            'tax_rate' => ['sometimes', 'required', 'numeric', 'min:0', 'max:100'],
            'currency' => ['sometimes', 'required', 'string', 'size:3'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'attributes_json' => ['nullable', 'array'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
