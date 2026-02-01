<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * 取得所有分類（含商品數量）
     */
    public function index(Request $request)
    {
        $query = Category::withCount('products');

        // 搜尋
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // 排序
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // 是否分頁
        if ($request->has('per_page')) {
            $categories = $query->paginate($request->per_page);
        } else {
            $categories = $query->get();
        }

        return response()->json([
            'success' => true,
            'categories' => $categories,
        ]);
    }

    /**
     * 建立分類
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        // 自動產生 slug
        $validated['slug'] = Str::slug($validated['name']);

        // 如果 slug 已存在，加上隨機字串
        if (Category::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] .= '-' . Str::random(4);
        }

        // 預設排序
        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = Category::max('sort_order') + 1;
        }

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => '分類建立成功',
            'category' => $category,
        ], 201);
    }

    /**
     * 取得單一分類
     */
    public function show(Category $category)
    {
        $category->loadCount('products');

        return response()->json([
            'success' => true,
            'category' => $category,
        ]);
    }

    /**
     * 更新分類
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        // 如果名稱改變，更新 slug
        if (isset($validated['name']) && $validated['name'] !== $category->name) {
            $validated['slug'] = Str::slug($validated['name']);
            if (Category::where('slug', $validated['slug'])->where('id', '!=', $category->id)->exists()) {
                $validated['slug'] .= '-' . Str::random(4);
            }
        }

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => '分類更新成功',
            'category' => $category,
        ]);
    }

    /**
     * 刪除分類
     */
    public function destroy(Category $category)
    {
        // 檢查是否有關聯商品
        if ($category->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => '此分類下仍有商品，無法刪除',
            ], 400);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => '分類已刪除',
        ]);
    }

    /**
     * 更新排序
     */
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:categories,id',
            'orders.*.sort_order' => 'required|integer',
        ]);

        foreach ($validated['orders'] as $order) {
            Category::where('id', $order['id'])
                ->update(['sort_order' => $order['sort_order']]);
        }

        return response()->json([
            'success' => true,
            'message' => '排序更新成功',
        ]);
    }
}
