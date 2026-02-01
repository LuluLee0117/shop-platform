<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * 獲取購物車內容
     */
    public function index(Request $request)
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with('product.category')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->current_price;
        });

        return response()->json([
            'cart_items' => $cartItems,
            'total' => $total,
            'items_count' => $cartItems->sum('quantity'),
        ]);
    }

    /**
     * 加入商品到購物車
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // 檢查庫存
        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'message' => '庫存不足',
            ], 400);
        }

        $cartItem = CartItem::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => $request->product_id,
            ],
            [
                'quantity' => \DB::raw('quantity + ' . $request->quantity),
            ]
        );

        // 如果是新建的，設定正確數量
        if ($cartItem->wasRecentlyCreated) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }

        return response()->json([
            'message' => '已加入購物車',
            'cart_item' => $cartItem->load('product'),
        ], 201);
    }

    /**
     * 更新購物車商品數量
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = $request->user()
            ->cartItems()
            ->findOrFail($id);

        // 檢查庫存
        if ($cartItem->product->stock_quantity < $request->quantity) {
            return response()->json([
                'message' => '庫存不足',
            ], 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json([
            'message' => '數量已更新',
            'cart_item' => $cartItem->load('product'),
        ]);
    }

    /**
     * 從購物車移除商品
     */
    public function destroy(Request $request, string $id)
    {
        $cartItem = $request->user()
            ->cartItems()
            ->findOrFail($id);

        $cartItem->delete();

        return response()->json([
            'message' => '已從購物車移除',
        ]);
    }

    /**
     * 清空購物車
     */
    public function clear(Request $request)
    {
        $request->user()->cartItems()->delete();

        return response()->json([
            'message' => '購物車已清空',
        ]);
    }
}
