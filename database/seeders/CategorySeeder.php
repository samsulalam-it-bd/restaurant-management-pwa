<?php
namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_ar' => 'شاورما', 'name_en' => 'Shawarma', 'icon' => '🌯', 'sort_order' => 1],
            ['name_ar' => 'برجر', 'name_en' => 'Burger', 'icon' => '🍔', 'sort_order' => 2],
            ['name_ar' => 'بيتزا', 'name_en' => 'Pizza', 'icon' => '🍕', 'sort_order' => 3],
            ['name_ar' => 'مقبلات', 'name_en' => 'Sides', 'icon' => '🍟', 'sort_order' => 4],
            ['name_ar' => 'مشروبات', 'name_en' => 'Drinks', 'icon' => '🥤', 'sort_order' => 5],
        ];
        
        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}