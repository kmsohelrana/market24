<?php

use Illuminate\Database\Seeder;

class AboutUsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'first_title' => 'My Supplier',
                'last_title' => 'Center',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas non reiciendis suscipit omnis dignissimos dolorem nostrum earum assumenda debitis et!',
            ],
        ];
        \DB::table('about_us')->insert($data);
    }
}
