<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
     * Controller で payload 組み立てをしなくてよいように、
     * 保存前の基本整形をここで行う。
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'currency' => strtoupper((string) $this->input('currency', 'JPY')),
            'is_published' => $this->boolean('is_published'),
            'sort_order' => (int) $this->input('sort_order', 0),
            'review_count_cache' => 0,
            'review_avg_cache' => 0,
            'favorite_count_cache' => 0,
        ]);
    }

    /**
     * 登録時バリデーション。
     */
    public function rules(): array
    {
        return [
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', 'unique:products,slug'],
            'product_no' => ['required', 'string', 'max:40', 'unique:products,product_no'],
            'status' => ['required', 'string', Rule::in(['draft', 'active', 'archived'])],
            'product_type' => ['required', 'string', Rule::in(['physical', 'digital', 'service'])],
            'is_published' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'tax_class' => ['required', 'string', 'max:30'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'currency' => ['required', 'string', 'size:3'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'attributes_json' => ['nullable', 'array'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'review_count_cache' => ['required', 'integer'],
            'review_avg_cache' => ['required', 'numeric'],
            'favorite_count_cache' => ['required', 'integer'],
        ];
    }
}
