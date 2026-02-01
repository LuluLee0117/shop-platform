<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * 取得所有商品（含分頁、搜尋、篩選）
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // 搜尋
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 分類篩選
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // 狀態篩選
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // 精選篩選
        if ($request->has('is_featured')) {
            $query->where('is_featured', $request->is_featured);
        }

        // 排序
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // 分頁
        $perPage = $request->get('per_page', 15);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }

    /**
     * 建立商品
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        // 自動產生 slug
        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(6);

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => '商品建立成功',
            'product' => $product->load('category'),
        ], 201);
    }

    /**
     * 取得單一商品
     */
    public function show(Product $product)
    {
        return response()->json([
            'success' => true,
            'product' => $product->load('category'),
        ]);
    }

    /**
     * 更新商品
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => '商品更新成功',
            'product' => $product->load('category'),
        ]);
    }

    /**
     * 刪除商品
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => '商品已刪除',
        ]);
    }

    /**
     * 批次更新狀態
     */
    public function batchUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id',
            'is_active' => 'required|boolean',
        ]);

        Product::whereIn('id', $validated['ids'])
            ->update(['is_active' => $validated['is_active']]);

        return response()->json([
            'success' => true,
            'message' => '批次更新完成',
        ]);
    }

    /**
     * 批次刪除
     */
    public function batchDelete(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id',
        ]);

        Product::whereIn('id', $validated['ids'])->delete();

        return response()->json([
            'success' => true,
            'message' => '批次刪除完成',
        ]);
    }

    /**
     * 切換精選狀態
     */
    public function toggleFeatured(Product $product)
    {
        $product->update(['is_featured' => !$product->is_featured]);

        return response()->json([
            'success' => true,
            'message' => $product->is_featured ? '已設為精選' : '已取消精選',
            'product' => $product,
        ]);
    }

    /**
     * 更新庫存
     */
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update(['stock' => $validated['stock']]);

        return response()->json([
            'success' => true,
            'message' => '庫存更新成功',
            'product' => $product,
        ]);
    }
}
