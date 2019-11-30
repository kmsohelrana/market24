<?php

use Illuminate\Database\Seeder;

class SubCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('sub_categories')->insert([

            [
                'category_id' => 1,
                'name' => 'Mobile',
                'slug' => 'Mobile',
                'details' => 'default',
            ],
            [
                'category_id' => 1,
                'name' => 'Laptops',
                'slug' => 'Laptops',
                'details' => 'default',
            ],
            [
                'category_id' => 1,
                'name' => 'Tablet',
                'slug' => 'Tablet',
                'details' => 'default',
            ],
            [
                'category_id' => 1,
                'name' => 'Desktop',
                'slug' => 'Desktop',
                'details' => 'default',
            ],
            [
                'category_id' => 2,
                'name' => 'Mobile Accessories',
                'slug' => 'Mobile-Accessories',
                'details' => 'default',
            ],
            [
                'category_id' => 2,
                'name' => 'Printers',
                'slug' => 'Printers',
                'details' => 'default',
            ],
            [
                'category_id' => 3,
                'name' => 'Television',
                'slug' => 'Television',
                'details' => 'default',
            ],
            [
                'category_id' => 3,
                'name' => 'Home & Audio',
                'slug' => 'Home-&-Audio',
                'details' => 'default',
            ],
            [
                'category_id' => 4,
                'name' => 'Bath & Body',
                'slug' => 'Bath-&-Body',
                'details' => 'default',
            ],
            [
                'category_id' => 4,
                'name' => 'Beauty Tools',
                'slug' => 'Beauty-Tools',
                'details' => 'default',
            ],
            [
                'category_id' => 5,
                'name' => 'Mother & Baby',
                'slug' => 'Mother-&-Baby',
                'details' => 'default',
            ],


            [
                'category_id' => 5,
                'name' => 'Feeding',
                'slug' => 'Feeding',
                'details' => 'default',
            ], [
                'category_id' => 6,
                'name' => 'Cat',
                'slug' => 'Cat',
                'details' => 'default',
            ], [
                'category_id' => 6,
                'name' => 'Dog',
                'slug' => 'Dog',
                'details' => 'default',
            ], [
                'category_id' => 7,
                'name' => 'Bath',
                'slug' => 'Bath',
                'details' => 'default',
            ], [
                'category_id' => 7,
                'name' => 'Bedding',
                'slug' => 'Bedding',
                'details' => 'default',
            ], [
                'category_id' => 8,
                'name' => 'Saree',
                'slug' => 'Saree',
                'details' => 'default',
            ], [
                'category_id' => 8,
                'name' => 'Kurtis',
                'slug' => 'Kurtis',
                'details' => 'default',
            ], [
                'category_id' => 9,
                'name' => 'Jeans',
                'slug' => 'Jeans',
                'details' => 'default',
            ], [
                'category_id' => 9,
                'name' => 'T-Shirt',
                'slug' => 'T-Shirt',
                'details' => 'default',
            ], [
                'category_id' => 10,
                'name' => 'Mens Watch',
                'slug' => 'Mens-Watch',
                'details' => 'default',
            ],  [
                'category_id' => 10,
                'name' => 'Womens Watch',
                'slug' => 'Womens-Watch',
                'details' => 'default',
            ],  [
                'category_id' => 11,
                'name' => 'Water Sports',
                'slug' => 'Water-Sports',
                'details' => 'default',
            ],  [
                'category_id' => 11,
                'name' => 'Team Sports',
                'slug' => 'Team-Sports',
                'details' => 'default',
            ],  [
                'category_id' => 12,
                'name' => 'Automobile',
                'slug' => 'Automobile',
                'details' => 'default',
            ], [
                'category_id' => 12,
                'name' => 'Motorcycle',
                'slug' => 'Motorcycle',
                'details' => 'default',
            ],


        ]);
    }
}
