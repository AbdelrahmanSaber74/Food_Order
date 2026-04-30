<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'Gourmet Express', 'group' => 'general'],
            ['key' => 'tax_percentage', 'value' => '14', 'group' => 'delivery'],
            ['key' => 'delivery_fee_base', 'value' => '20', 'group' => 'delivery'],
            ['key' => 'cashback_percentage', 'value' => '5', 'group' => 'loyalty'],
            ['key' => 'min_order_amount', 'value' => '50', 'group' => 'order'],
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'system'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
