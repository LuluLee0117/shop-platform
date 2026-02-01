<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => '海味珍品',
                'slug' => 'dried-seafood',
                'description' => '嚴選烏魚子、魷魚、蝦米等頂級海味乾貨',
                'is_active' => true,
            ],
            [
                'name' => '特選香菇',
                'slug' => 'mushrooms',
                'description' => '台灣埔里、日本、中國產地嚴選香菇',
                'is_active' => true,
            ],
            [
                'name' => '干貝鮑魚',
                'slug' => 'scallops',
                'description' => '北海道干貝、智利鮑魚、花膠海參',
                'is_active' => true,
            ],
            [
                'name' => '年節禮盒',
                'slug' => 'gift-sets',
                'description' => '精美禮盒包裝，送禮自用兩相宜',
                'is_active' => true,
            ],
            [
                'name' => '養生食材',
                'slug' => 'health-foods',
                'description' => '燕窩、人蔘、枸杞等養生滋補品',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $index => $category) {
            Category::create(array_merge($category, ['sort_order' => $index]));
        }
    }
}
