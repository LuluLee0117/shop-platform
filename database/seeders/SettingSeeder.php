<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // 公告設定
            [
                'key' => 'announcement_text',
                'value' => '🎁 全館消費滿 $2000 免運費 ｜ 年節禮盒預購中 🎁',
                'type' => 'text',
                'group' => 'announcement',
                'label' => '公告文字',
            ],
            [
                'key' => 'announcement_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'announcement',
                'label' => '顯示公告',
            ],
            [
                'key' => 'announcement_bg_color',
                'value' => '#78350f',
                'type' => 'text',
                'group' => 'announcement',
                'label' => '公告背景色',
            ],

            // 運費設定
            [
                'key' => 'free_shipping_threshold',
                'value' => '2000',
                'type' => 'number',
                'group' => 'shipping',
                'label' => '免運門檻',
            ],
            [
                'key' => 'shipping_fee',
                'value' => '100',
                'type' => 'number',
                'group' => 'shipping',
                'label' => '運費',
            ],

            // 網站基本設定
            [
                'key' => 'site_name',
                'value' => 'OOOOO行',
                'type' => 'text',
                'group' => 'general',
                'label' => '網站名稱',
            ],
            [
                'key' => 'site_slogan',
                'value' => '南北貨專門店',
                'type' => 'text',
                'group' => 'general',
                'label' => '網站標語',
            ],
            [
                'key' => 'contact_phone',
                'value' => '02-2345-6789',
                'type' => 'text',
                'group' => 'contact',
                'label' => '聯絡電話',
            ],
            [
                'key' => 'contact_email',
                'value' => 'service@jiansheng.com.tw',
                'type' => 'text',
                'group' => 'contact',
                'label' => '聯絡信箱',
            ],
            [
                'key' => 'contact_address',
                'value' => '台北市大同區迪化街一段123號',
                'type' => 'text',
                'group' => 'contact',
                'label' => '地址',
            ],

            // 營業時間設定
            [
                'key' => 'business_hours_monday_friday',
                'value' => '09:00 - 19:00',
                'type' => 'text',
                'group' => 'hours',
                'label' => '週一至週五',
            ],
            [
                'key' => 'business_hours_saturday',
                'value' => '09:00 - 18:00',
                'type' => 'text',
                'group' => 'hours',
                'label' => '週六',
            ],
            [
                'key' => 'business_hours_sunday',
                'value' => '10:00 - 17:00',
                'type' => 'text',
                'group' => 'hours',
                'label' => '週日',
            ],
            [
                'key' => 'customer_service_hours',
                'value' => '24H',
                'type' => 'text',
                'group' => 'hours',
                'label' => '線上客服',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
