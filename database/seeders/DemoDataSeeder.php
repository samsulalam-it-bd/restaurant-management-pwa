<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Combo;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        Product::truncate();
        Slider::truncate();
        Combo::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Categories
        $cats = [
            ['name_en' => 'Burgers', 'name_ar' => 'برجر', 'image' => '/storage/demo/cat_burgers.png', 'is_active' => true, 'sort_order' => 1],
            ['name_en' => 'Pizza', 'name_ar' => 'بيتزا', 'image' => '/storage/demo/cat_pizza.png', 'is_active' => true, 'sort_order' => 2],
            ['name_en' => 'Pasta', 'name_ar' => 'بستا', 'image' => '/storage/demo/cat_pasta.png', 'is_active' => true, 'sort_order' => 3],
            ['name_en' => 'Beverages', 'name_ar' => 'مشروبات', 'image' => '/storage/demo/cat_drinks.png', 'is_active' => true, 'sort_order' => 4],
            ['name_en' => 'Desserts', 'name_ar' => 'حلويات', 'image' => '/storage/demo/cat_desserts.png', 'is_active' => true, 'sort_order' => 5],
        ];

        foreach ($cats as $cat) {
            Category::create($cat);
        }

        $burgerId = Category::where('name_en', 'Burgers')->first()->id;
        $pizzaId = Category::where('name_en', 'Pizza')->first()->id;
        $pastaId = Category::where('name_en', 'Pasta')->first()->id;
        $drinkId = Category::where('name_en', 'Beverages')->first()->id;
        $dessertId = Category::where('name_en', 'Desserts')->first()->id;

        // 2. Products
        $products = [
            [
                'name_en' => 'Double Cheese Burger', 'name_ar' => 'دبل تشيز برجر',
                'description_en' => 'Juicy double beef patty with melting cheddar.', 'description_ar' => 'برجر لحم دبل مع جبن شيدر ذائب.',
                'category_id' => $burgerId, 'regular_price' => 45, 'sale_price' => 35,
                'primary_image' => '/storage/demo/prod_burger_cheese.png', 'is_featured' => true, 'in_stock' => true
            ],
            [
                'name_en' => 'Classic Margherita Pizza', 'name_ar' => 'مارجريتا بيتزا',
                'description_en' => 'Fresh mozzarella, tomato sauce, and basil.', 'description_ar' => 'موزاريلا طازجة، صوص طماطم وريحان.',
                'category_id' => $pizzaId, 'regular_price' => 55, 'sale_price' => null,
                'primary_image' => '/storage/demo/prod_pizza_margherita.png', 'is_featured' => true, 'in_stock' => true
            ],
            [
                'name_en' => 'Creamy Chicken Alfredo', 'name_ar' => 'فيتوتشيني ألفريدو',
                'description_en' => 'Pasta with creamy white sauce and grilled chicken.', 'description_ar' => 'بستا مع صوص أبيض ودجاج مشوي.',
                'category_id' => $pastaId, 'regular_price' => 50, 'sale_price' => 45,
                'primary_image' => '/storage/demo/prod_pasta_alfredo.png', 'is_featured' => false, 'in_stock' => true
            ],
            [
                'name_en' => 'Chocolate Lava Cake', 'name_ar' => 'لافا كيك',
                'description_en' => 'Warm chocolate cake with a molten center.', 'description_ar' => 'كيكة شوكولاتة دافئة مع قلب ذائب.',
                'category_id' => $dessertId, 'regular_price' => 30, 'sale_price' => null,
                'primary_image' => '/storage/demo/prod_dessert_lava.png', 'is_featured' => true, 'in_stock' => true
            ],
            [
                'name_en' => 'Fresh Orange Juice', 'name_ar' => 'عصير برتقال طازج',
                'description_en' => '100% natural cold pressed orange juice.', 'description_ar' => 'عصير برتقال طبيعي ١٠٠٪.',
                'category_id' => $drinkId, 'regular_price' => 15, 'sale_price' => null,
                'primary_image' => '/storage/demo/cat_drinks.png', 'is_featured' => false, 'in_stock' => true
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }

        // 3. Sliders
        Slider::create([
            'title_en' => 'Welcome to Acca Tume', 'title_ar' => 'أهلاً بكم في مطعمنا',
            'description_en' => 'The best food experience in town.', 'description_ar' => 'أفضل تجربة طعام في المدينة.',
            'image' => '/storage/demo/slider_offer_1.png',
            'button_text' => 'Order Now', 'button_link' => '/menu', 'is_active' => true, 'sort_order' => 1
        ]);

        // 4. Combos
        Combo::create([
            'name_en' => 'Family Feast', 'name_ar' => 'وجبة العائلة',
            'description_en' => '2 Burgers + 1 Pizza + 2 Drinks', 'description_ar' => '٢ برجر + ١ بيتزا + ٢ مشروب',
            'image' => '/storage/demo/slider_offer_1.png',
            'combo_price' => 120, 'regular_total' => 160, 'is_active' => true
        ]);
    }
}
