<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    /**
     * 取得所有幻燈片
     */
    public function index()
    {
        $slides = Slide::orderBy('sort_order')->get();

        return response()->json([
            'slides' => $slides,
        ]);
    }

    /**
     * 建立幻燈片
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|string',  // 已上傳的圖片路徑
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date|after:start_at',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? Slide::max('sort_order') + 1;
        $validated['is_active'] = $validated['is_active'] ?? true;

        $slide = Slide::create($validated);

        return response()->json([
            'message' => '幻燈片建立成功',
            'slide' => $slide,
        ], 201);
    }

    /**
     * 取得單一幻燈片
     */
    public function show(Slide $slide)
    {
        return response()->json([
            'slide' => $slide,
        ]);
    }

    /**
     * 更新幻燈片
     */
    public function update(Request $request, Slide $slide)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date',
        ]);

        $slide->update($validated);

        return response()->json([
            'message' => '幻燈片更新成功',
            'slide' => $slide->fresh(),
        ]);
    }

    /**
     * 刪除幻燈片
     */
    public function destroy(Slide $slide)
    {
        // 刪除圖片檔案
        if ($slide->image && str_starts_with($slide->image, '/storage/')) {
            $path = str_replace('/storage/', 'public/', $slide->image);
            Storage::delete($path);
        }

        $slide->delete();

        return response()->json([
            'message' => '幻燈片已刪除',
        ]);
    }

    /**
     * 更新排序
     */
    public function updateSort(Request $request)
    {
        $request->validate([
            'slides' => 'required|array',
            'slides.*.id' => 'required|exists:slides,id',
            'slides.*.sort_order' => 'required|integer',
        ]);

        foreach ($request->slides as $item) {
            Slide::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json([
            'message' => '排序已更新',
        ]);
    }

    /**
     * 切換啟用狀態
     */
    public function toggleActive(Slide $slide)
    {
        $slide->update(['is_active' => !$slide->is_active]);

        return response()->json([
            'message' => $slide->is_active ? '幻燈片已啟用' : '幻燈片已停用',
            'slide' => $slide,
        ]);
    }
}
