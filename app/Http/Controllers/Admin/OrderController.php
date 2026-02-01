<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * 取得所有訂單（含分頁、搜尋、篩選）
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // 搜尋（訂單編號、收件人姓名）
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('shipping_name', 'like', "%{$search}%")
                  ->orWhere('shipping_phone', 'like', "%{$search}%");
            });
        }

        // 狀態篩選
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // 日期範圍篩選
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // 金額範圍篩選
        if ($request->has('min_total') && $request->min_total) {
            $query->where('total', '>=', $request->min_total);
        }
        if ($request->has('max_total') && $request->max_total) {
            $query->where('total', '<=', $request->max_total);
        }

        // 排序
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // 分頁
        $perPage = $request->get('per_page', 15);
        $orders = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

    /**
     * 取得單一訂單詳情
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return response()->json([
            'success' => true,
            'order' => $order,
        ]);
    }

    /**
     * 更新訂單狀態
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => "訂單狀態已從「{$this->getStatusLabel($oldStatus)}」更新為「{$this->getStatusLabel($validated['status'])}」",
            'order' => $order,
        ]);
    }

    /**
     * 更新訂單備註
     */
    public function updateNote(Request $request, Order $order)
    {
        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $order->update(['admin_note' => $validated['admin_note']]);

        return response()->json([
            'success' => true,
            'message' => '備註已更新',
            'order' => $order,
        ]);
    }

    /**
     * 更新物流資訊
     */
    public function updateShipping(Request $request, Order $order)
    {
        $validated = $request->validate([
            'tracking_number' => 'nullable|string|max:100',
            'shipping_company' => 'nullable|string|max:100',
        ]);

        $order->update($validated);

        // 如果有物流編號，自動更新狀態為已出貨
        if ($validated['tracking_number'] && $order->status === 'processing') {
            $order->update(['status' => 'shipped']);
        }

        return response()->json([
            'success' => true,
            'message' => '物流資訊已更新',
            'order' => $order,
        ]);
    }

    /**
     * 批次更新狀態
     */
    public function batchUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:orders,id',
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        Order::whereIn('id', $validated['ids'])
            ->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => '批次更新完成',
        ]);
    }

    /**
     * 取得訂單統計
     */
    public function statistics(Request $request)
    {
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $stats,
        ]);
    }

    /**
     * 匯出訂單
     */
    public function export(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // 應用相同的篩選邏輯
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        // 轉換為匯出格式
        $exportData = $orders->map(function ($order) {
            return [
                '訂單編號' => $order->order_number,
                '訂單日期' => $order->created_at->format('Y-m-d H:i:s'),
                '會員姓名' => $order->user->name ?? '訪客',
                '會員信箱' => $order->user->email ?? '',
                '收件人' => $order->shipping_name,
                '收件電話' => $order->shipping_phone,
                '收件地址' => $order->shipping_address,
                '訂單金額' => $order->total,
                '訂單狀態' => $this->getStatusLabel($order->status),
                '物流公司' => $order->shipping_company ?? '',
                '物流編號' => $order->tracking_number ?? '',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $exportData,
        ]);
    }

    /**
     * 取得狀態標籤
     */
    private function getStatusLabel($status)
    {
        $labels = [
            'pending' => '待處理',
            'processing' => '處理中',
            'shipped' => '已出貨',
            'completed' => '已完成',
            'cancelled' => '已取消',
        ];

        return $labels[$status] ?? $status;
    }
}
