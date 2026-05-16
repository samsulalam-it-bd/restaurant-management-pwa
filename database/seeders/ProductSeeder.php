<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ১. Shawarma Plate (Category ID: 1)
        $shawarma = Product::create([
            'name_ar' => 'شاورما بلات',
            'name_en' => 'Shawarma Plate',
            'description_ar' => 'دجاج متبل مع أرز وسلطة',
            'description_en' => 'Seasoned chicken with rice and salad',
            'category_id' => 1,
            'regular_price' => 28.00,
            'sale_price' => 25.00,
            'calories' => 520,
            'prep_time_minutes' => 15,
            'servings' => '1-2 persons',
            'spice_level' => 2,
            'is_featured' => true,
            
            // ✅ Sizes JSON Array
            'sizes' => [
                ['name_ar' => 'صغير', 'name_en' => 'Small', 'price_modifier' => 0, 'servings' => '1 person', 'calories' => 520, 'is_default' => true, 'sort_order' => 1],
                ['name_ar' => 'كبير', 'name_en' => 'Large', 'price_modifier' => 10.00, 'servings' => '2-3 persons', 'calories' => 980, 'sort_order' => 2],
            ],
            
            // ✅ Addons & Modifiers JSON Array (Sauces & Add-ons combined)
            'addons' => [
                ['type' => 'sauce', 'name_ar' => 'ثوم', 'name_en' => 'Garlic', 'price_modifier' => 0, 'allow_multiple' => true, 'max_selection' => 3, 'sort_order' => 1],
                ['type' => 'sauce', 'name_ar' => 'حار', 'name_en' => 'Chili', 'price_modifier' => 0, 'allow_multiple' => true, 'max_selection' => 3, 'sort_order' => 2],
                ['type' => 'sauce', 'name_ar' => 'مايونيز', 'name_en' => 'Mayo', 'price_modifier' => 2.00, 'allow_multiple' => true, 'max_selection' => 3, 'sort_order' => 3],
                ['type' => 'addon', 'name_ar' => 'جبن إضافي', 'name_en' => 'Extra Cheese', 'price_modifier' => 5.00, 'allow_multiple' => true, 'sort_order' => 4],
                ['type' => 'addon', 'name_ar' => 'بطاطس', 'name_en' => 'French Fries', 'price_modifier' => 6.00, 'allow_multiple' => true, 'sort_order' => 5],
                ['type' => 'temperature', 'name_ar' => 'حار جداً', 'name_en' => 'Extra Hot', 'price_modifier' => 0, 'sort_order' => 6],
                ['type' => 'temperature', 'name_ar' => 'عادي', 'name_en' => 'Normal', 'price_modifier' => 0, 'sort_order' => 7],
                ['type' => 'temperature', 'name_ar' => 'خفيف', 'name_en' => 'Mild', 'price_modifier' => 0, 'sort_order' => 8],
            ]
        ]);

        // ২. Chicken Burger (Category ID: 2)
        $burger = Product::create([
            'name_ar' => 'برجر دجاج مقرمش',
            'name_en' => 'Crispy Chicken Burger',
            'description_ar' => 'برجر دجاج مقرمش مع صوص خاص',
            'description_en' => 'Crispy chicken burger with special sauce',
            'category_id' => 2,
            'regular_price' => 32.00,
            'sale_price' => 28.00,
            'calories' => 650,
            'prep_time_minutes' => 12,
            'servings' => '1 person',
            'spice_level' => 1,
            'is_featured' => true,
            
            // ✅ Sizes JSON Array
            'sizes' => [
                ['name_ar' => 'عادي', 'name_en' => 'Regular', 'price_modifier' => 0, 'is_default' => true],
                ['name_ar' => 'دبل', 'name_en' => 'Double', 'price_modifier' => 12.00],
            ],
            
            // ✅ Addons JSON Array
            'addons' => [
                ['type' => 'addon', 'name_ar' => 'بيكون', 'name_en' => 'Bacon', 'price_modifier' => 5.00, 'allow_multiple' => true],
                ['type' => 'addon', 'name_ar' => 'جبن شيدر', 'name_en' => 'Cheddar Cheese', 'price_modifier' => 4.00, 'allow_multiple' => true],
            ]
        ]);

        // ৩. Pepperoni Pizza (Category ID: 3)
        $pizza = Product::create([
            'name_ar' => 'بيتزا بيبروني',
            'name_en' => 'Pepperoni Pizza',
            'description_ar' => 'عجينة إيطالية مع بيبروني وجبن موزاريلا',
            'description_en' => 'Italian crust with pepperoni and mozzarella',
            'category_id' => 3,
            'regular_price' => 45.00,
            'sale_price' => 40.00,
            'calories' => 850,
            'prep_time_minutes' => 20,
            'servings' => '2-3 persons',
            'spice_level' => 2,
            'is_featured' => true,
            
            // ✅ Sizes JSON Array
            'sizes' => [
                ['name_ar' => 'متوسط', 'name_en' => 'Medium', 'price_modifier' => 0, 'is_default' => true],
                ['name_ar' => 'كبير', 'name_en' => 'Large', 'price_modifier' => 15.00],
                ['name_ar' => 'عائلي', 'name_en' => 'Family', 'price_modifier' => 25.00],
            ],
            
            // ✅ Addons JSON Array
            'addons' => [
                ['type' => 'addon', 'name_ar' => 'زيتون', 'name_en' => 'Olives', 'price_modifier' => 3.00, 'allow_multiple' => true],
                ['type' => 'addon', 'name_ar' => 'فطر', 'name_en' => 'Mushrooms', 'price_modifier' => 4.00, 'allow_multiple' => true],
            ]
        ]);

        // ৪. French Fries (Category ID: 4)
        Product::create([
            'name_ar' => 'بطاطس مقلية',
            'name_en' => 'French Fries',
            'category_id' => 4,
            'regular_price' => 10.00,
            'calories' => 320,
            'prep_time_minutes' => 8,
            'servings' => '1 person',
            'sizes' => [], // Default empty array
            'addons' => [] // Default empty array
        ]);

        // ৫. Fresh Orange Juice (Category ID: 5)
        Product::create([
            'name_ar' => 'عصير برتقال طازج',
            'name_en' => 'Fresh Orange Juice',
            'category_id' => 5,
            'regular_price' => 12.00,
            'calories' => 110,
            'prep_time_minutes' => 5,
            'servings' => '1 person',
            'sizes' => [], // Default empty array
            'addons' => [] // Default empty array
        ]);
    }
}