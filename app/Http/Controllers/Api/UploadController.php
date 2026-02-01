<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    /**
     * 上傳幻燈片圖片
     */
    public function uploadSlide(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 最大 5MB
        ]);

        $file = $request->file('image');
        $filename = 'slide_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        // 使用 public disk 儲存到 storage/app/public/slides
        $path = $file->storeAs('slides', $filename, 'public');

        return response()->json([
            'success' => true,
            'message' => '幻燈片圖片上傳成功',
            'path' => Storage::disk('public')->url($path),
            'filename' => $filename,
        ]);
    }

    /**
     * 上傳商品圖片
     */
    public function uploadProduct(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $file = $request->file('image');
        $filename = 'product_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        // 使用 public disk 儲存到 storage/app/public/products
        $path = $file->storeAs('products', $filename, 'public');

        return response()->json([
            'success' => true,
            'message' => '商品圖片上傳成功',
            'path' => Storage::disk('public')->url($path),
            'filename' => $filename,
        ]);
    }

    /**
     * 上傳分類圖片
     */
    public function uploadCategory(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $file = $request->file('image');
        $filename = 'category_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        // 使用 public disk 儲存到 storage/app/public/categories
        $path = $file->storeAs('categories', $filename, 'public');

        return response()->json([
            'success' => true,
            'message' => '分類圖片上傳成功',
            'path' => Storage::disk('public')->url($path),
            'filename' => $filename,
        ]);
    }

    /**
     * 刪除圖片
     */
    public function delete(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        // 從 /storage/xxx 轉換為 public/xxx
        $path = str_replace('/storage/', 'public/', $request->path);

        if (Storage::exists($path)) {
            Storage::delete($path);
            return response()->json([
                'success' => true,
                'message' => '圖片已刪除',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '圖片不存在',
        ], 404);
    }
}
