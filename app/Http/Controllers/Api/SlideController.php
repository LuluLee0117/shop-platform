<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    /**
     * 取得所有啟用的幻燈片（前台用）
     */
    public function index()
    {
        $slides = Slide::active()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($slide) {
                return [
                    'id' => $slide->id,
                    'title' => $slide->title,
                    'subtitle' => $slide->subtitle,
                    'description' => $slide->description,
                    'image' => $slide->image_url,
                    'link' => $slide->link,
                    'button_text' => $slide->button_text,
                ];
            });

        return response()->json([
            'slides' => $slides,
        ]);
    }
}
