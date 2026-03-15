<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    /**
     * 商品一覧を返す。
     */
    public function index(Request $request, ProductRepository $repository): AnonymousResourceCollection
    {
        $limit = (int) $request->integer('limit', 20);
        $brandCode = (string) $request->query('brand_code', '');
        $categorySlug = (string) $request->query('category_slug', '');
        $days = (int) $request->integer('days', 30);

        $rows = $repository->getList(
            limit: $limit,
            brandCode: $brandCode,
            categorySlug: $categorySlug,
            days: $days,
        );

        return ProductListResource::collection(collect($rows));
    }

    /**
     * 商品詳細を返す。
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product);
    }

    /**
     * 商品を登録する。
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $product = Product::create($request->validated());

        return new ProductResource($product);
    }

    /**
     * 商品を更新する。
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return new ProductResource($product->refresh());
    }

    /**
     * 商品を論理削除する。
     */
    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }
}
