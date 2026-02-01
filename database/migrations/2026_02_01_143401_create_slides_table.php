<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();           // 標題
            $table->string('subtitle')->nullable();        // 副標題
            $table->text('description')->nullable();       // 描述
            $table->string('image');                       // 圖片路徑
            $table->string('link')->nullable();            // 連結網址
            $table->string('button_text')->nullable();     // 按鈕文字
            $table->integer('sort_order')->default(0);     // 排序
            $table->boolean('is_active')->default(true);   // 是否啟用
            $table->timestamp('start_at')->nullable();     // 開始時間
            $table->timestamp('end_at')->nullable();       // 結束時間
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
