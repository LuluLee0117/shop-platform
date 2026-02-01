<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * 獲取所有分類
     */
    public function index()
    {
        $categories = Category::active()
            ->with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'categories' => $categories,
        ]);
    }

    /**
     * 獲取單一分類詳情
     */
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->active()
            ->with(['children', 'products' => function ($query) {
                $query->active()->limit(20);
            }])
            ->firstOrFail();

        return response()->json([
            'category' => $category,
        ]);
    }

    /**
     * 獲取分類下的商品
     */
    public function products(string $slug)
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        
        $products = $category->products()
            ->active()
            ->paginate(12);

        return response()->json([
            'category' => $category,
            'products' => $products,
        ]);
    }
}
