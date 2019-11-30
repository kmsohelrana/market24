<?php
use Illuminate\Database\Seeder;

class AddressTableSeeder extends Seeder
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
                'address' => 'Address: House # 26, Road # 7, Block # C, Niketon, Gulshan 1, Dhaka-1212, Bangladesh',
                'cell' => '+880 1772 888 999',
                'email'=>'info@enteridea.com',
            ],
        ];
        \DB::table('addresses')->insert($data);
    }
}
