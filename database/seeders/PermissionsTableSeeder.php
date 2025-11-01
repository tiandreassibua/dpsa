<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $guard_name = "web";

        // users
        Permission::create(["name" => "users index", "guard_name" => $guard_name]);
        Permission::create(["name" => "users create", "guard_name" => $guard_name]);
        Permission::create(["name" => "users edit", "guard_name" => $guard_name]);
        Permission::create(["name" => "users delete", "guard_name" => $guard_name]);

        // roles
        Permission::create(["name" => "roles index", "guard_name" => $guard_name]);
        Permission::create(["name" => "roles create", "guard_name" => $guard_name]);
        Permission::create(["name" => "roles edit", "guard_name" => $guard_name]);
        Permission::create(["name" => "roles delete", "guard_name" => $guard_name]);

        // permission
        Permission::create(["name" => "permissions index", "guard_name" => $guard_name]);
        Permission::create(["name" => "permissions create", "guard_name" => $guard_name]);
        Permission::create(["name" => "permissions edit", "guard_name" => $guard_name]);
        Permission::create(["name" => "permissions delete", "guard_name" => $guard_name]);

        // clients
        Permission::create(["name" => "clients index", "guard_name" => $guard_name]);
        Permission::create(["name" => "clients create", "guard_name" => $guard_name]);
        Permission::create(["name" => "clients edit", "guard_name" => $guard_name]);
        Permission::create(["name" => "clients delete", "guard_name" => $guard_name]);
    }
}