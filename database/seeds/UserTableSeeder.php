<?php

use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('users')->insert([
            [
                'full_name' => 'Md Sohel Rana',
                'assistant_name' => 'Jack',
                'assistant_gender' => 'male',
                'email' => 'info.kmsohel@gmail.com',
                'address' => 'House # 107, Road # 5, Block # D, Banani
                    Gulshan 1, Dhaka-1212, Bangladesh.',
                'mobile_number' => '01674961086',
                'password' => bcrypt('12345678'),
            ]

        ]);

    }
}
