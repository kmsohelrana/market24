<?php
use Illuminate\Database\Seeder;

class ProductTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('products')->insert([
            [
                'category_id' => 1,
                'subcategory_id' => 1,
                'brand_id' => 1,
                'name' => 'Xeomi Redmi note 7S ',
                'slug' => 'xeomi-redmi-note-7S',
                'reward_points' => 3,
                'stock_quantity' => 12,
                'price' => 19990,
            ],
            [
                'category_id' => 1,
                'subcategory_id' => 1,
                'brand_id' => 1,
                'name' => 'Xeomi Redmi 7',
                'slug' => 'xeomi-redmi-7',
                'reward_points' => 3,
                'stock_quantity' => 12,
                'price' => 14990,
            ],

            [
                'category_id' => 1,
                'subcategory_id' => 1,
                'brand_id' => 1,
                'name' => 'Xeomi mi',
                'slug' => 'xeomi-mi ',
                'reward_points' => 3,
                'stock_quantity' => 12,
                'price' => 16650,
            ],

            [
                'category_id' => 1,
                'subcategory_id' => 1,
                'brand_id' => 2,
                'name' => 'Samsung note 3s',
                'slug' => 'samsung-note-3s ',
                'reward_points' => 3,
                'stock_quantity' => 12,
                'price' => 22990,
            ],

            [
                'category_id' => 1,
                'subcategory_id' => 1,
                'brand_id' => 2,
                'name' => 'Samsung M20',
                'slug' => 'samsung-m20 ',
                'reward_points' => 3,
                'stock_quantity' => 12,
                'price' => 15990,
            ],

            [
                'category_id' => 2,
                'subcategory_id' => 5,
                'brand_id' => 1,
                'name' => 'Mobile Attire',
                'slug' => 'Mobile-Attire ',
                'reward_points' => 3,
                'stock_quantity' => 12,
                'price' => 350,
            ],[
                'category_id' => 3,
                'subcategory_id' => 7,
                'brand_id' => 1,
                'name' => 'Toshiba',
                'slug' => 'Toshiba ',
                'stock_quantity' => 12,
                'price' => 55000,
                'reward_points' => 3,
            ],[
                'category_id' => 4,
                'subcategory_id' => 9,
                'brand_id' => 1,
                'name' => 'Coco Shea',
                'slug' => 'Coco-Shea ',
                'stock_quantity' => 12,
                'price' => 490,
                'reward_points' => 3,
            ],[
                'category_id' => 5,
                'subcategory_id' => 12,
                'brand_id' => 2,
                'name' => 'Avent',
                'slug' => 'Avent ',
                'stock_quantity' => 12,
                'price' => 180,
                'reward_points' => 3,
            ],[
                'category_id' => 6,
                'subcategory_id' => 13,
                'brand_id' => 1,
                'name' => 'Whiskas',
                'slug' => 'Whiskas ',
                'stock_quantity' => 12,
                'price' => 200,
                'reward_points' => 3,
            ],[
                'category_id' => 7,
                'subcategory_id' => 16,
                'brand_id' => 2,
                'name' => 'Haven',
                'slug' => 'Haven ',
                'stock_quantity' => 12,
                'price' => 2200,
                'reward_points' => 3,
            ],[
                'category_id' => 8,
                'subcategory_id' => 17,
                'brand_id' => 1,
                'name' => 'YV',
                'slug' => 'YV ',
                'stock_quantity' => 12,
                'price' => 1550,
                'reward_points' => 3,
            ],[
                'category_id' => 9,
                'subcategory_id' => 20,
                'brand_id' => 2,
                'name' => 'D & G',
                'slug' => 'D-&-G ',
                'stock_quantity' => 12,
                'price' => 400,
                'reward_points' => 3,
            ],[
                'category_id' => 10,
                'subcategory_id' => 21,
                'brand_id' => 1,
                'name' => 'Hugo Boss',
                'slug' => 'Hugo-Boss ',
                'stock_quantity' => 12,
                'price' => 2000,
                'reward_points' => 3,
            ],[
                'category_id' => 11,
                'subcategory_id' => 23,
                'brand_id' => 1,
                'name' => 'Aquarius',
                'slug' => 'Aquarius ',
                'stock_quantity' => 12,
                'price' => 110,
                'reward_points' => 3,
            ],[
                'category_id' => 12,
                'subcategory_id' => 26,
                'brand_id' => 2,
                'name' => 'Suzuki',
                'slug' => 'Suzuki ',
                'stock_quantity' => 12,
                'price' => 220000,
                'reward_points' => 3,
            ],


        ]);
    }
}
