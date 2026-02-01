<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seafoodCategory = Category::where('slug', 'dried-seafood')->first();
        $mushroomCategory = Category::where('slug', 'mushrooms')->first();
        $scallopCategory = Category::where('slug', 'scallops')->first();
        $giftCategory = Category::where('slug', 'gift-sets')->first();
        $healthCategory = Category::where('slug', 'health-foods')->first();

        $products = [
            // 海味珍品
            [
                'category_id' => $seafoodCategory->id,
                'name' => '頂級野生烏魚子（大）',
                'slug' => 'premium-mullet-roe-large',
                'description' => '嚴選台灣西部沿海野生烏魚，經傳統古法鹽漬日曬製成。油脂豐厚，口感綿密，是宴客送禮的首選。每片約 180-200g。',
                'short_description' => '台灣野生・古法鹽漬・油脂豐厚',
                'price' => 2800,
                'sale_price' => null,
                'sku' => 'SEA-001',
                'stock_quantity' => 50,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $seafoodCategory->id,
                'name' => '頂級野生烏魚子（中）',
                'slug' => 'premium-mullet-roe-medium',
                'description' => '嚴選台灣西部沿海野生烏魚，經傳統古法鹽漬日曬製成。每片約 120-150g，適合小家庭享用。',
                'short_description' => '台灣野生・中片裝・家庭首選',
                'price' => 1800,
                'sale_price' => 1680,
                'sku' => 'SEA-002',
                'stock_quantity' => 80,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $seafoodCategory->id,
                'name' => '澎湖小管乾',
                'slug' => 'penghu-dried-squid',
                'description' => '澎湖海域現撈小管，低溫乾燥保留原味。肉質Q彈，可直接炙燒或煮湯，鮮甜無比。',
                'short_description' => '澎湖直送・低溫乾燥・鮮甜Q彈',
                'price' => 580,
                'sale_price' => null,
                'sku' => 'SEA-003',
                'stock_quantity' => 100,
                'is_active' => true,
                'is_featured' => false,
            ],
            // 特選香菇
            [
                'category_id' => $mushroomCategory->id,
                'name' => '埔里特大冬菇',
                'slug' => 'puli-premium-shiitake',
                'description' => '南投埔里高山栽培，冬季採收的特大冬菇。傘面厚實，紋路清晰，香氣濃郁，是煲湯燉品的上等食材。',
                'short_description' => '埔里高山・傘厚肉實・香氣濃郁',
                'price' => 880,
                'sale_price' => null,
                'sku' => 'MUSH-001',
                'stock_quantity' => 60,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $mushroomCategory->id,
                'name' => '日本特選花菇',
                'slug' => 'japan-premium-flower-mushroom',
                'description' => '日本九州產地直送，自然裂紋形成獨特花紋。口感爽脆，適合清蒸、紅燒等各式料理。',
                'short_description' => '日本九州・天然花紋・口感爽脆',
                'price' => 1280,
                'sale_price' => 1180,
                'sku' => 'MUSH-002',
                'stock_quantity' => 40,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $mushroomCategory->id,
                'name' => '台灣段木香菇',
                'slug' => 'taiwan-log-shiitake',
                'description' => '傳統段木栽培，生長週期長達一年以上。香氣特別濃郁，營養價值高，是養生料理的最佳選擇。',
                'short_description' => '傳統段木・自然生長・營養豐富',
                'price' => 650,
                'sale_price' => null,
                'sku' => 'MUSH-003',
                'stock_quantity' => 70,
                'is_active' => true,
                'is_featured' => false,
            ],
            // 干貝鮑魚
            [
                'category_id' => $scallopCategory->id,
                'name' => '北海道頂級干貝（3S）',
                'slug' => 'hokkaido-scallop-3s',
                'description' => '日本北海道宗谷產干貝，3S 特大規格。低溫急凍鎖住鮮甜，解凍即可料理。每包約 500g/8-10 顆。',
                'short_description' => '北海道宗谷・3S特大・鮮甜飽滿',
                'price' => 1680,
                'sale_price' => null,
                'sku' => 'SCAL-001',
                'stock_quantity' => 45,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $scallopCategory->id,
                'name' => '智利頂級鮑魚罐頭',
                'slug' => 'chile-premium-abalone',
                'description' => '智利純淨海域養殖鮑魚，肉質細嫩，口感彈牙。即開即食，佐餐宴客皆宜。每罐 425g / 6頭鮑。',
                'short_description' => '智利養殖・即開即食・6頭裝',
                'price' => 1280,
                'sale_price' => 1180,
                'sku' => 'SCAL-002',
                'stock_quantity' => 55,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $scallopCategory->id,
                'name' => '特選花膠筒',
                'slug' => 'premium-fish-maw',
                'description' => '精選深海大魚魚鰾製成，富含膠原蛋白。泡發後Q彈爽滑，是滋補養顏的珍貴食材。',
                'short_description' => '深海魚鰾・膠原蛋白・滋補聖品',
                'price' => 2200,
                'sale_price' => null,
                'sku' => 'SCAL-003',
                'stock_quantity' => 30,
                'is_active' => true,
                'is_featured' => false,
            ],
            // 養生食材
            [
                'category_id' => $healthCategory->id,
                'name' => '印尼頂級官燕盞',
                'slug' => 'indonesia-premium-birds-nest',
                'description' => '印尼加里曼丹島純淨環境採集，官燕等級，盞形完整飽滿。富含唾液酸，是養顏滋補的極品。',
                'short_description' => '印尼官燕・盞形完整・養顏聖品',
                'price' => 3800,
                'sale_price' => 3500,
                'sku' => 'HEALTH-001',
                'stock_quantity' => 25,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $healthCategory->id,
                'name' => '寧夏特級枸杞王',
                'slug' => 'ningxia-premium-goji',
                'description' => '寧夏中寧產地直送，顆粒飽滿，色澤鮮紅。可直接食用或泡茶、煲湯，是日常養生的好選擇。',
                'short_description' => '寧夏中寧・顆粒飽滿・養生必備',
                'price' => 480,
                'sale_price' => null,
                'sku' => 'HEALTH-002',
                'stock_quantity' => 120,
                'is_active' => true,
                'is_featured' => false,
            ],
            // 年節禮盒
            [
                'category_id' => $giftCategory->id,
                'name' => '豪華海味珍品禮盒',
                'slug' => 'luxury-seafood-gift-set',
                'description' => '內含：頂級烏魚子一片、北海道干貝一包、日本花菇一盒。精美木質禮盒包裝，附提袋。送禮大方得體。',
                'short_description' => '烏魚子+干貝+花菇・木質禮盒・送禮首選',
                'price' => 4980,
                'sale_price' => 4680,
                'sku' => 'GIFT-001',
                'stock_quantity' => 30,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $giftCategory->id,
                'name' => '養生滋補禮盒',
                'slug' => 'health-gift-set',
                'description' => '內含：官燕盞 50g、特級枸杞 300g、紅棗 200g、桂圓乾 200g。典雅禮盒設計，傳達滿滿心意。',
                'short_description' => '燕窩+枸杞+紅棗+桂圓・養生四寶',
                'price' => 2980,
                'sale_price' => null,
                'sku' => 'GIFT-002',
                'stock_quantity' => 40,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $giftCategory->id,
                'name' => '香菇干貝雙享禮盒',
                'slug' => 'mushroom-scallop-gift-set',
                'description' => '內含：埔里特大冬菇 300g、北海道干貝一包。實用又大方的組合，適合送給重視養生的長輩。',
                'short_description' => '香菇+干貝・實用組合・長輩最愛',
                'price' => 1980,
                'sale_price' => 1880,
                'sku' => 'GIFT-003',
                'stock_quantity' => 50,
                'is_active' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
