<?php

use Illuminate\Database\Seeder;

class ServiceCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('service_categories')->insert([

            [
                'name' => 'Plumber',
                'slug' => 'Plumber',
            ],
            [
                'name' => 'Car Rental',
                'slug' => 'Electronic-Accessories',
            ],
            [
                'name' => 'Cleaning',
                'slug' => 'Cleaning',
            ],
        ]);
    }
}
