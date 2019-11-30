<?php
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('categories')->insert([

            [
                'name' => 'Electronic Devices',
                'slug' => 'Electronic-Devices',
            ],
            [
                'name' => 'Electronic Accessories',
                'slug' => 'Electronic-Accessories',
            ],
            [
                'name' => 'TV & Home Appliances',
                'slug' => 'TV-&-Home-Appliances',
            ],
            [
                'name' => 'Health & Beauty',
                'slug' => 'Health-&-Beauty',
            ],
            [
                'name' => 'Babies & Toys',
                'slug' => 'Babies-&-Toys',
            ],

            [
                'name' => 'Groceries & Pets',
                'slug' => 'Groceries-&-Pets',
            ],

                [
                    'name' => 'Home & Leifestyle',
                    'slug' => ',Home-&-Leifestyle',
                ],
                [
                    'name' => 'Womens Fashion',
                    'slug' => 'Womens-Fashion',
                ],

                [
                    'name' => 'Mens Fashion',
                    'slug' => 'Mens-Fashion',
                ],

                [
                    'name' => 'Watches & Accessories',
                    'slug' => 'Watches-&-Accessories',
                ],

            [
                'name' => 'Sports & Outdoor',
                'slug' => 'Sports-&-Outdoor',

            ],
                [   'name' => 'Automative & motorbike',
                    'slug' => 'Automative-&-motorbike',


                    ],





        ]);
    }

}
