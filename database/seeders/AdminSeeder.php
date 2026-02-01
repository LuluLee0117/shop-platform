<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 建立管理員帳號
        User::updateOrCreate(
            ['email' => 'admin@jiansheng.com.tw'],
            [
                'name' => '系統管理員',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // 建立測試管理員
        User::updateOrCreate(
            ['email' => 'manager@jiansheng.com.tw'],
            [
                'name' => '店長',
                'password' => Hash::make('manager123'),
                'role' => 'admin',
            ]
        );

        $this->command->info('管理員帳號建立完成！');
        $this->command->info('帳號：admin@jiansheng.com.tw / 密碼：admin123');
        $this->command->info('帳號：manager@jiansheng.com.tw / 密碼：manager123');
    }
}
