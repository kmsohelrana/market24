<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;


class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',

            'product-list',
            'product-create',
            'product-edit',
            'product-delete',

            'category-list',
            'category-create',
            'category-edit',
            'category-delete',

            'subcategory-list',
            'subcategory-create',
            'subcategory-edit',
            'subcategory-delete',

            'brand-list',
            'brand-create',
            'brand-edit',
            'brand-delete',

            'order-list',
            'order-create',
            'order-edit',
            'order-delete',

            'service-list',
            'service-create',
            'service-edit',
            'service-delete',

            'servicecategory-list',
            'servicecategory-create',
            'servicecategory-edit',
            'servicecategory-delete',

            'productrequest-list',
            'productrequest-create',
            'productrequest-edit',
            'productrequest-delete',

            'serviceassistantrequest-list',
            'serviceassistantrequest-create',
            'serviceassistantrequest-edit',
            'serviceassistantrequest-delete',

            'courierrequest-list',
            'courierrequest-create',
            'courierrequest-edit',
            'courierrequest-delete',

            'negotiationrequest-list',
            'negotiationrequest-create',
            'negotiationrequest-edit',
            'negotiationrequest-delete',

            'testimonial-list',
            'testimonial-create',
            'testimonial-edit',
            'testimonial-delete',

            'partner-list',
            'partner-create',
            'partner-edit',
            'partner-delete',

            'team-list',
            'team-create',
            'team-edit',
            'team-delete',

            'aboutus-list',
            'aboutus-create',
            'aboutus-edit',
            'aboutus-delete',

            'page-list',
            'page-create',
            'page-edit',
            'page-delete',

            'address-list',
            'address-create',
            'address-edit',
            'address-delete',

            'contact-list',
            'contact-create',
            'contact-edit',
            'contact-delete',

            'blog-list',
            'blog-create',
            'blog-edit',
            'blog-delete',


        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission,
            'guard_name'=>'admin'
            ]);
        }
    }
}
