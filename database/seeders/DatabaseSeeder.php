<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 建立測試用戶
        User::factory()->create([
            'name' => '測試用戶',
            'email' => 'test@example.com',
        ]);

        // 執行其他 Seeder
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
