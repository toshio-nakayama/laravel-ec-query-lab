<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductRepository
{
    /**
     * 商品一覧を取得する。
     */
    public function getList(int $limit = 20, string $brandCode = '', string $categorySlug = '', int $days = 30): array
    {
        $filters = $this->normalizeListFilters($limit, $brandCode, $categorySlug, $days);
        $query = $this->buildListQuery($filters);

        $rows = $query
            ->select($this->selectListColumns())
            ->orderByDesc('products.created_at')
            ->limit($filters['limit'])
            ->get();

        return $this->transformRows($rows);
    }

    /**
     * 一覧用フィルタを正規化する。
     */
    private function normalizeListFilters(int $limit, string $brandCode, string $categorySlug, int $days): array
    {
        return [
            'limit' => max(1, min($limit, 100)),
            'brand_code' => trim($brandCode),
            'category_slug' => trim($categorySlug),
            'days' => max(1, min($days, 365)),
            'start_date' => now()->subDays(max(1, min($days, 365)))->startOfDay(),
        ];
    }

    /**
     * 商品一覧取得のクエリを組み立てる。
     */
    private function buildListQuery(array $filters): EloquentBuilder
    {
        $query = Product::query()
            ->join('brands as b', 'b.id', '=', 'products.brand_id')
            ->joinSub($this->variantStatsSub(), 'vs', function (JoinClause $join): void {
                $join->on('vs.product_id', '=', 'products.id');
            })
            ->leftJoin('product_categories as pc', function (JoinClause $join): void {
                $join->on('pc.product_id', '=', 'products.id')
                    ->where('pc.is_primary', '=', 1);
            })
            ->leftJoin('categories as c', 'c.id', '=', 'pc.category_id')
            ->leftJoinSub($this->reviewStatsSub(), 'rs', function (JoinClause $join): void {
                $join->on('rs.product_id', '=', 'products.id');
            })
            ->leftJoinSub($this->favoriteStatsSub(), 'fs', function (JoinClause $join): void {
                $join->on('fs.product_id', '=', 'products.id');
            })
            ->leftJoinSub($this->salesStatsSub($filters['start_date']), 'ss', function (JoinClause $join): void {
                $join->on('ss.product_id', '=', 'products.id');
            })
            ->where('products.is_published', true)
            ->whereNull('products.deleted_at');

        return $this->applyListFilters($query, $filters);
    }

    /**
     * 検索条件を適用する。
     */
    private function applyListFilters(EloquentBuilder $query, array $filters): EloquentBuilder
    {
        return $query
            ->when($filters['brand_code'] !== '', function (EloquentBuilder $builder) use ($filters): void {
                $builder->where('b.code', $filters['brand_code']);
            })
            ->when($filters['category_slug'] !== '', function (EloquentBuilder $builder) use ($filters): void {
                $builder->where('c.slug', $filters['category_slug']);
            });
    }

    /**
     * SKU 集計サブクエリ。
     */
    private function variantStatsSub(): QueryBuilder
    {
        return DB::table('product_variants as pv')
            ->select('pv.product_id')
            ->selectRaw('COUNT(*) as variant_count')
            ->selectRaw('MIN(COALESCE(pv.sale_price, pv.price)) as min_price')
            ->selectRaw('MAX(COALESCE(pv.sale_price, pv.price)) as max_price')
            ->whereNull('pv.deleted_at')
            ->groupBy('pv.product_id');
    }

    /**
     * レビュー集計サブクエリ。
     */
    private function reviewStatsSub(): QueryBuilder
    {
        return DB::table('reviews as r')
            ->select('r.product_id')
            ->selectRaw('COUNT(*) as review_count')
            ->selectRaw('ROUND(AVG(r.rating), 2) as review_avg')
            ->where('r.status', 'approved')
            ->groupBy('r.product_id');
    }

    /**
     * お気に入り件数集計サブクエリ。
     */
    private function favoriteStatsSub(): QueryBuilder
    {
        return DB::table('wishlists as w')
            ->select('w.product_id')
            ->selectRaw('COUNT(*) as favorite_count')
            ->groupBy('w.product_id');
    }

    /**
     * 直近売上集計サブクエリ。
     */
    private function salesStatsSub($startDate): QueryBuilder
    {
        return DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->select('oi.product_id')
            ->selectRaw('SUM(oi.quantity) as sold_qty')
            ->whereIn('o.status', ['confirmed', 'packing', 'shipped', 'completed'])
            ->where('o.placed_at', '>=', $startDate)
            ->groupBy('oi.product_id');
    }

    /**
     * 一覧で返す列。
     */
    private function selectListColumns(): array
    {
        return [
            'products.id',
            'products.name',
            'products.slug',
            'products.product_no',
            'products.status',
            'products.is_published',
            'products.created_at',
            'b.code as brand_code',
            'b.name as brand_name',
            'c.slug as primary_category_slug',
            'c.name as primary_category_name',
            DB::raw('vs.variant_count as variant_count'),
            DB::raw('vs.min_price as min_price'),
            DB::raw('vs.max_price as max_price'),
            DB::raw('COALESCE(rs.review_count, 0) as review_count'),
            DB::raw('COALESCE(rs.review_avg, 0) as review_avg'),
            DB::raw('COALESCE(fs.favorite_count, 0) as favorite_count'),
            DB::raw('COALESCE(ss.sold_qty, 0) as sold_qty'),
        ];
    }

    /**
     * 取得結果を配列へ変換する。
     */
    private function transformRows(Collection $rows): array
    {
        return $rows->map(function ($row) {
            return method_exists($row, 'toArray')
                ? $row->toArray()
                : (array) $row;
        })->all();
    }
}
