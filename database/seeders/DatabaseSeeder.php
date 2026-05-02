<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            SettingSeeder::class,
            StaffSeeder::class,
            TestOrderSeeder::class,
        ]);
    }
}