<?php

namespace Database\Seeders;

use App\Models\Slide;
use Illuminate\Database\Seeder;

class SlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'OOOOO行',
                'subtitle' => '傳承三代的南北貨老店',
                'description' => '自1965年創立，堅持選用最優質的食材，為您帶來最道地的台灣味。',
                'image' => '/storage/slides/slide1.jpg', // 預設路徑，需要替換
                'link' => '/products',
                'button_text' => '探索商品',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => '頂級烏魚子',
                'subtitle' => '台灣野生 • 傳統工法',
                'description' => '嚴選台灣西海岸野生烏魚，遵循古法日曬製作，金黃飽滿、口感綿密。',
                'image' => '/storage/slides/slide2.jpg',
                'link' => '/products?category=dried-seafood',
                'button_text' => '立即選購',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => '年節禮盒',
                'subtitle' => '送禮自用兩相宜',
                'description' => '精選南北貨禮盒，讓您的心意更顯珍貴。',
                'image' => '/storage/slides/slide3.jpg',
                'link' => '/products?category=gift-sets',
                'button_text' => '查看禮盒',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => '埔里香菇',
                'subtitle' => '台灣在地 • 自然栽培',
                'description' => '來自埔里山區，純淨水質與溫潤氣候孕育出的極品香菇。',
                'image' => '/storage/slides/slide4.jpg',
                'link' => '/products?category=mushrooms',
                'button_text' => '了解更多',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            Slide::create($slide);
        }
    }
}
