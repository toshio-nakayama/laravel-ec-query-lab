<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductListResource extends JsonResource
{
    /**
     * 一覧用の JSON へ整形する。
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) data_get($this->resource, 'id', 0),
            'name' => data_get($this->resource, 'name'),
            'slug' => data_get($this->resource, 'slug'),
            'product_no' => data_get($this->resource, 'product_no'),
            'status' => data_get($this->resource, 'status'),
            'is_published' => (bool) data_get($this->resource, 'is_published', false),
            'created_at' => data_get($this->resource, 'created_at'),
            'brand_code' => data_get($this->resource, 'brand_code'),
            'brand_name' => data_get($this->resource, 'brand_name'),
            'primary_category_slug' => data_get($this->resource, 'primary_category_slug'),
            'primary_category_name' => data_get($this->resource, 'primary_category_name'),
            'variant_count' => (int) data_get($this->resource, 'variant_count', 0),
            'min_price' => (float) data_get($this->resource, 'min_price', 0),
            'max_price' => (float) data_get($this->resource, 'max_price', 0),
            'review_count' => (int) data_get($this->resource, 'review_count', 0),
            'review_avg' => (float) data_get($this->resource, 'review_avg', 0),
            'favorite_count' => (int) data_get($this->resource, 'favorite_count', 0),
            'sold_qty' => (int) data_get($this->resource, 'sold_qty', 0),
        ];
    }
}
