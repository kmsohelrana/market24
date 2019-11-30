<?php

use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('product_images')->insert([
            [
                'product_id' => 1,
                'image' => 'uploads/images/Xiaomi-Redmi-Note-7S.jpg',
            ],
            [
                'product_id' => 2,
                'image' => 'uploads/images/xiaomi-redmi-note-7s-price-malaysia-2.jpg',
            ],

            [
                'product_id' => 3,
                'image' => 'uploads/images/ASUS-ZENFONE-4-SELFIE-LITE-main.jpg',
            ],

            [
                'product_id' => 4,
                'image' => 'uploads/images/ZenFone_4_Selfie_ZD553KL_L_1.jpg',
            ],

            [
                'product_id' => 5,
                'image' => 'uploads/images/asus-zenfone-max-2016-(2gb-ram)-mobile-phone-large-1.jpg',
            ],

            [
                'product_id' => 6,
                'image' => 'uploads/images/iwatch.jpg',
            ],

            [
                'product_id' => 7,
                'image' => 'uploads/images/zerocaldrinks.jpg',
            ],[
                'product_id' => 8,
                'image' => 'uploads/images/led.jpg',
            ],[
                'product_id' => 9,
                'image' => 'uploads/images/saree.jpg',
            ],[
                'product_id' => 10,
                'image' => 'uploads/images/motorcycle.jpg',
            ],[
                'product_id' => 11,
                'image' => 'uploads/images/bedding.jpg',
            ],[
                'product_id' => 12,
                'image' => 'uploads/images/t-shirt.jpg',
            ],[
                'product_id' => 13,
                'image' => 'uploads/images/catfood.jpg',
            ],[
                'product_id' => 14,
                'image' => 'uploads/images/feeder.jpg',
            ],[
                'product_id' => 15,
                'image' => 'uploads/images/facemask.jpg',
            ],[
                'product_id' => 16,
                'image' => 'uploads/images/mobilecover.jpg',
            ],

        ]);
    }
}
