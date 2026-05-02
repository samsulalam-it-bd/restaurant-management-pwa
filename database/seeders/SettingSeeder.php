<?php
namespace Database\Seeders;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create([
            'key_name' => 'store_info',
            'value_json' => json_encode([
                'name_ar' => 'مطعمنا',
                'name_en' => 'Our Restaurant',
                'phone' => '966501234567',
                'vat_number' => '310123456700003',
            ])
        ]);

        Setting::create([
            'key_name' => 'delivery_zones',
            'value_json' => json_encode([
                ['name' => 'Olaya', 'min_order' => 25, 'fee' => 5],
                ['name' => 'Malaz', 'min_order' => 25, 'fee' => 5],
            ])
        ]);
    }
}