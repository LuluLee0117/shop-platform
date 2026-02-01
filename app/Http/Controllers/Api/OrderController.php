<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * 獲取用戶訂單列表
     */
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return response()->json([
            'orders' => $orders,
        ]);
    }

    /**
     * 建立新訂單
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'nullable|string|max:100',
            'shipping_postal_code' => 'nullable|string|max:20',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'message' => '購物車是空的',
            ], 400);
        }

        // 檢查庫存
        foreach ($cartItems as $item) {
            if ($item->product->stock_quantity < $item->quantity) {
                return response()->json([
                    'message' => '商品 "' . $item->product->name . '" 庫存不足',
                ], 400);
            }
        }

        DB::beginTransaction();
        try {
            // 計算總額
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->current_price;
            });

            $shippingFee = $subtotal >= 1000 ? 0 : 60; // 滿 1000 免運費
            $total = $subtotal + $shippingFee;

            // 建立訂單
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $user->id,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'discount' => 0,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
                'notes' => $request->notes,
            ]);

            // 建立訂單項目並扣除庫存
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->product->current_price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->quantity * $item->product->current_price,
                ]);

                // 扣除庫存
                $item->product->decrement('stock_quantity', $item->quantity);
            }

            // 清空購物車
            $user->cartItems()->delete();

            DB::commit();

            return response()->json([
                'message' => '訂單建立成功',
                'order' => $order->load('items'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => '訂單建立失敗',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 獲取訂單詳情
     */
    public function show(Request $request, string $orderNumber)
    {
        $order = $request->user()
            ->orders()
            ->where('order_number', $orderNumber)
            ->with('items.product')
            ->firstOrFail();

        return response()->json([
            'order' => $order,
        ]);
    }

    /**
     * 取消訂單
     */
    public function cancel(Request $request, string $orderNumber)
    {
        $order = $request->user()
            ->orders()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if (!in_array($order->status, ['pending', 'processing'])) {
            return response()->json([
                'message' => '此訂單無法取消',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // 恢復庫存
            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }

            $order->update(['status' => 'cancelled']);

            DB::commit();

            return response()->json([
                'message' => '訂單已取消',
                'order' => $order,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => '取消訂單失敗',
            ], 500);
        }
    }
}
