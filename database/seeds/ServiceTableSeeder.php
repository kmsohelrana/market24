<?php

use Illuminate\Database\Seeder;

class ServiceTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('services')->insert([
            [
                'servicecategory_id' => 1,
                'name' => 'Plumber Service',
                'slug' => 'plumber-service',
                'image_url' => 'uploads/images/plumb.jpg',
                'short_description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd',
                'description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd sdghsjkh sdhsj sjdhjksd jsdhjskhb bdbsjkbd sjkdhsj ',
            ],
            [
                'servicecategory_id' => 1,
                'name' => 'Rent A Car Service',
                'slug' => 'rent-a-car-service',
                'image_url' => 'uploads/images/car.png',
                'short_description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd',
                'description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd sdghsjkh sdhsj sjdhjksd jsdhjskhb bdbsjkbd sjkdhsj ',
            ],

            [
                'servicecategory_id' => 2,
                'name' => 'Cleaning Service',
                'slug' => 'Cleaning-Service',
                'image_url' => 'uploads/images/clean.jpg',
                'short_description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd',
                'description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd sdghsjkh sdhsj sjdhjksd jsdhjskhb bdbsjkbd sjkdhsj ',
            ],

            [
                'servicecategory_id' => 2,
                'name' => 'Beauty Service',
                'slug' => 'Beauty-Service',
                'image_url' => 'uploads/images/beauty.jpg',
                'short_description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd',
                'description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd sdghsjkh sdhsj sjdhjksd jsdhjskhb bdbsjkbd sjkdhsj ',
            ],

            [
                'servicecategory_id' => 2,
                'name' => 'Car Washing Service',
                'slug' => 'Car-Service',
                'image_url' => 'uploads/images/wash.jpg',
                'short_description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd',
                'description' => 'sygsagdhjasd sawdus syhdgs sgds sugdjksd sdghsjkh sdhsj sjdhjksd jsdhjskhb bdbsjkbd sjkdhsj ',
            ],

        ]);
    }
}
