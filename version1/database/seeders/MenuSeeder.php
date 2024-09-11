<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menus')->insert([
            ['name' => 'Dashboard', 'slug' => 'dashboard', 'url' => '/dashboard', 'parent_id' => null, 'icon' => 'mdi mdi-home', 'order'=> 1],

            ['name' => 'Settings', 'slug' => 'settings', 'url' => '/settings', 'parent_id' => null, 'icon' => 'mdi mdi-settings','order'=> 3],

            ['name' => 'Tenants', 'slug' => 'tenant', 'url' => '/', 'parent_id' => null, 'icon' => 'menu-icon tf-icons mdi mdi-home-outline', 'order'=> 2],

            ['name' => 'Tenant Registration', 'slug' => 'tenant-registration', 'url' => 'tenant-registration', 'parent_id' => 3, 'icon' => 'menu-icon tf-icons mdi mdi-account-plus-outline', 'order'=> 0],

            ['name' => 'Tenant List', 'slug' => 'tenant-list', 'url' => 'tenant-list', 'parent_id' => 3, 'icon' => 'menu-icon tf-icons mdi mdi-account-plus-outline', 'order'=> 0],


            ['name' => 'User Management', 'slug' => 'user-management', 'url' => '/users', 'parent_id' => 2, 'icon' => 'mdi mdi-account', 'order'=> 0],
        ]);
        
    }
}
