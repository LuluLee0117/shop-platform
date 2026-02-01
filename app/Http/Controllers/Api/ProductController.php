<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * 獲取商品列表
     */
    public function index(Request $request)
    {
        $query = Product::active()->with('category');

        // 分類過濾
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 價格範圍過濾
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // 排序
        $sortField = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        $products = $query->paginate($request->get('per_page', 12));

        return response()->json([
            'products' => $products,
        ]);
    }

    /**
     * 獲取商品詳情
     */
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with('category')
            ->firstOrFail();

        // 獲取相關商品
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->limit(4)
            ->get();

        return response()->json([
            'product' => $product,
            'related_products' => $relatedProducts,
        ]);
    }

    /**
     * 搜尋商品
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1',
        ]);

        $products = Product::active()
            ->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('description', 'like', '%' . $request->q . '%')
                    ->orWhere('sku', 'like', '%' . $request->q . '%');
            })
            ->with('category')
            ->paginate(12);

        return response()->json([
            'query' => $request->q,
            'products' => $products,
        ]);
    }

    /**
     * 獲取精選商品
     */
    public function featured()
    {
        $products = Product::active()
            ->featured()
            ->with('category')
            ->limit(8)
            ->get();

        return response()->json([
            'products' => $products,
        ]);
    }

    /**
     * 獲取最新商品
     */
    public function latest()
    {
        $products = Product::active()
            ->with('category')
            ->latest()
            ->limit(8)
            ->get();

        return response()->json([
            'products' => $products,
        ]);
    }
}
