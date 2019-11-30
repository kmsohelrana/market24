<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         $this->call(UserTableSeeder::class);
         $this->call(AdminTableSeeder::class);
         $this->call(CategorySeeder::class);
         $this->call(SubCategoryTableSeeder::class);
         $this->call(BrandTableSeeder::class);
         $this->call(ProductTableSeeder::class);
         $this->call(ServiceTableSeeder::class);
         $this->call(ServiceCategoryTableSeeder::class);
         $this->call(PermissionTableSeeder::class);
         $this->call(ProductImageSeeder::class);
         $this->call(DistrictsTableSeeder::class);
//         $this->call(AppsCountriesTableSeeder::class);
//         $this->call(AboutUsTableSeeder::class);
         $this->call(AddressTableSeeder::class);
//         $this->call(CategorySeeder::class);

    }
}
