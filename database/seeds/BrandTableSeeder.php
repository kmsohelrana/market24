<?php

use Illuminate\Database\Seeder;

class BrandTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('brands')->insert([
            [
                'name' => 'Xiaomi',
                'slug' => 'Xiaomi',
            ],
            [
                'name' => 'Samsung',
                'slug' => 'Samsung',
            ],
            [
                'name' => 'Huawei',
                'slug' => 'Huawei',
            ],
            [
                'name' => 'Asus',
                'slug' => 'Asus',
            ],
            [
                'name' => 'Mobile Attire',
                'slug' => 'Mobile-Attire',
            ],[
                'name' => 'Cannon',
                'slug' => 'Cannon',
            ],[
                'name' => 'Toshiba',
                'slug' => 'Toshiba',
            ],[
                'name' => 'Sharp',
                'slug' => 'Sharp',
            ],[
                'name' => 'Coco Shea',
                'slug' => 'Coco-Shea',
            ],[
                'name' => 'Kylie',
                'slug' => 'Kylie',
            ],[
                'name' => 'Medela',
                'slug' => 'Medela',
            ],[
                'name' => 'Avent',
                'slug' => 'Avent',
            ],[
                'name' => 'Whiskas',
                'slug' => 'Whiskas',
            ],[
                'name' => 'Cesar',
                'slug' => 'Cesar',
            ], [
                'name' => 'Clear Water',
                'slug' => 'Clear-Water',
            ],[
                'name' => 'Haven',
                'slug' => 'Haven',
            ],[
                'name' => 'YV',
                'slug' => 'YV',
            ],[
                'name' => 'Jaypur Kurti',
                'slug' => 'Jaypur-Kurti',
            ],[
                'name' => 'Diesel',
                'slug' => 'Diesel',
            ],[
                'name' => 'D & G',
                'slug' => 'D-&-G',
            ],[
                'name' => 'Hugo Boss',
                'slug' => 'Hugo-Boss',
            ],[
                'name' => 'Julius',
                'slug' => 'Julius',
            ],[
                'name' => 'Aquarius',
                'slug' => 'Aquarius',
            ],[
                'name' => 'TeamMeUp',
                'slug' => 'TeamMeUp',
            ],[
                'name' => 'Ford',
                'slug' => 'Ford',
            ],[
                'name' => 'Suzuki',
                'slug' => 'Suzuki',
            ],

            ]);
    }
}
