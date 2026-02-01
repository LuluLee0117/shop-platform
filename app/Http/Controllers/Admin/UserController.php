<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * 取得所有會員（含分頁、搜尋）
     */
    public function index(Request $request)
    {
        $query = User::withCount('orders')
            ->withSum('orders', 'total');

        // 搜尋
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 角色篩選
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // 排序
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // 分頁
        $perPage = $request->get('per_page', 15);
        $users = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    /**
     * 建立會員（管理員）
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,admin',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json([
            'success' => true,
            'message' => '會員建立成功',
            'user' => $user,
        ], 201);
    }

    /**
     * 取得單一會員
     */
    public function show(User $user)
    {
        $user->loadCount('orders')
            ->loadSum('orders', 'total');

        // 取得最近訂單
        $user->recent_orders = $user->orders()
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'user' => $user,
        ]);
    }

    /**
     * 更新會員
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'sometimes|required|in:user,admin',
        ]);

        if (isset($validated['password']) && $validated['password']) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => '會員更新成功',
            'user' => $user,
        ]);
    }

    /**
     * 刪除會員
     */
    public function destroy(User $user)
    {
        // 不允許刪除自己
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => '無法刪除自己的帳號',
            ], 400);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => '會員已刪除',
        ]);
    }

    /**
     * 取得會員訂單歷史
     */
    public function orders(User $user)
    {
        $orders = $user->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

    /**
     * 會員統計
     */
    public function statistics()
    {
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'users' => User::where('role', 'user')->count(),
            'today_new' => User::whereDate('created_at', today())->count(),
            'this_month_new' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $stats,
        ]);
    }
}
