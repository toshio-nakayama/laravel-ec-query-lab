<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * 詳細用の JSON へ整形する。
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) data_get($this->resource, 'id', 0),
            'brand_id' => data_get($this->resource, 'brand_id') !== null ? (int) data_get($this->resource, 'brand_id') : null,
            'name' => data_get($this->resource, 'name'),
            'slug' => data_get($this->resource, 'slug'),
            'product_no' => data_get($this->resource, 'product_no'),
            'status' => data_get($this->resource, 'status'),
            'product_type' => data_get($this->resource, 'product_type'),
            'is_published' => (bool) data_get($this->resource, 'is_published', false),
            'published_at' => data_get($this->resource, 'published_at'),
            'tax_class' => data_get($this->resource, 'tax_class'),
            'tax_rate' => (float) data_get($this->resource, 'tax_rate', 0),
            'currency' => data_get($this->resource, 'currency'),
            'short_description' => data_get($this->resource, 'short_description'),
            'description' => data_get($this->resource, 'description'),
            'attributes_json' => data_get($this->resource, 'attributes_json'),
            'sort_order' => (int) data_get($this->resource, 'sort_order', 0),
            'review_count_cache' => (int) data_get($this->resource, 'review_count_cache', 0),
            'review_avg_cache' => (float) data_get($this->resource, 'review_avg_cache', 0),
            'favorite_count_cache' => (int) data_get($this->resource, 'favorite_count_cache', 0),
            'created_at' => data_get($this->resource, 'created_at'),
            'updated_at' => data_get($this->resource, 'updated_at'),
            'deleted_at' => data_get($this->resource, 'deleted_at'),
        ];
    }
}
