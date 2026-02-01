<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SlideController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SlideController as AdminSlideController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 公開 API 路由 (無需認證)
|--------------------------------------------------------------------------
*/

// 認證相關
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 分類
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);
Route::get('/categories/{slug}/products', [CategoryController::class, 'products']);

// 商品
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/featured', [ProductController::class, 'featured']);
Route::get('/products/latest', [ProductController::class, 'latest']);
Route::get('/products/{slug}', [ProductController::class, 'show']);

// 幻燈片
Route::get('/slides', [SlideController::class, 'index']);

// 網站設定 (公開)
Route::get('/settings', function () {
    return response()->json([
        'announcement' => \App\Models\Setting::getGroup('announcement'),
        'general' => \App\Models\Setting::getGroup('general'),
        'contact' => \App\Models\Setting::getGroup('contact'),
        'shipping' => \App\Models\Setting::getGroup('shipping'),
        'hours' => \App\Models\Setting::getGroup('hours'),
    ]);
});

/*
|--------------------------------------------------------------------------
| 需要認證的 API 路由
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    // 用戶認證
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user', [AuthController::class, 'updateProfile']);

    // 購物車
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);
    Route::delete('/cart', [CartController::class, 'clear']);

    // 訂單
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{orderNumber}', [OrderController::class, 'show']);
    Route::post('/orders/{orderNumber}/cancel', [OrderController::class, 'cancel']);

});

/*
|--------------------------------------------------------------------------
| 後台管理 API 路由 (需要管理員權限)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->group(function () {
        
        // 儀表板
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);
        Route::get('/dashboard/recent-orders', [AdminDashboardController::class, 'recentOrders']);
        Route::get('/dashboard/sales-trend', [AdminDashboardController::class, 'salesTrend']);
        Route::get('/dashboard/top-products', [AdminDashboardController::class, 'topProducts']);
        Route::get('/dashboard/order-status', [AdminDashboardController::class, 'orderStatusDistribution']);

        // 商品管理
        Route::get('/products', [AdminProductController::class, 'index']);
        Route::post('/products', [AdminProductController::class, 'store']);
        Route::get('/products/{product}', [AdminProductController::class, 'show']);
        Route::put('/products/{product}', [AdminProductController::class, 'update']);
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy']);
        Route::post('/products/batch-status', [AdminProductController::class, 'batchUpdateStatus']);
        Route::post('/products/batch-delete', [AdminProductController::class, 'batchDelete']);
        Route::post('/products/{product}/toggle-featured', [AdminProductController::class, 'toggleFeatured']);
        Route::put('/products/{product}/stock', [AdminProductController::class, 'updateStock']);

        // 分類管理
        Route::get('/categories', [AdminCategoryController::class, 'index']);
        Route::post('/categories', [AdminCategoryController::class, 'store']);
        Route::get('/categories/{category}', [AdminCategoryController::class, 'show']);
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update']);
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy']);
        Route::post('/categories/update-order', [AdminCategoryController::class, 'updateOrder']);

        // 訂單管理
        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::get('/orders/statistics', [AdminOrderController::class, 'statistics']);
        Route::get('/orders/export', [AdminOrderController::class, 'export']);
        Route::get('/orders/{order}', [AdminOrderController::class, 'show']);
        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus']);
        Route::put('/orders/{order}/note', [AdminOrderController::class, 'updateNote']);
        Route::put('/orders/{order}/shipping', [AdminOrderController::class, 'updateShipping']);
        Route::post('/orders/batch-status', [AdminOrderController::class, 'batchUpdateStatus']);

        // 會員管理
        Route::get('/users', [AdminUserController::class, 'index']);
        Route::get('/users/statistics', [AdminUserController::class, 'statistics']);
        Route::post('/users', [AdminUserController::class, 'store']);
        Route::get('/users/{user}', [AdminUserController::class, 'show']);
        Route::put('/users/{user}', [AdminUserController::class, 'update']);
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy']);
        Route::get('/users/{user}/orders', [AdminUserController::class, 'orders']);

        // 幻燈片管理
        Route::get('/slides', [AdminSlideController::class, 'index']);
        Route::post('/slides', [AdminSlideController::class, 'store']);
        Route::get('/slides/{slide}', [AdminSlideController::class, 'show']);
        Route::put('/slides/{slide}', [AdminSlideController::class, 'update']);
        Route::delete('/slides/{slide}', [AdminSlideController::class, 'destroy']);
        Route::post('/slides/sort', [AdminSlideController::class, 'updateSort']);
        Route::post('/slides/{slide}/toggle', [AdminSlideController::class, 'toggleActive']);

        // 圖片上傳
        Route::post('/upload/slide', [UploadController::class, 'uploadSlide']);
        Route::post('/upload/product', [UploadController::class, 'uploadProduct']);
        Route::post('/upload/category', [UploadController::class, 'uploadCategory']);
        Route::delete('/upload', [UploadController::class, 'delete']);

        // 網站設定
        Route::put('/settings', function (\Illuminate\Http\Request $request) {
            $settings = $request->input('settings', []);
            foreach ($settings as $setting) {
                \App\Models\Setting::updateOrCreate(
                    ['key' => $setting['key']],
                    [
                        'value' => $setting['value'],
                        'type' => $setting['type'] ?? 'text',
                        'group' => $setting['group'] ?? 'general',
                    ]
                );
            }
            return response()->json(['success' => true, 'message' => '設定已更新']);
        });
    });
