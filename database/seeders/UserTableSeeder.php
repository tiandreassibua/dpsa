<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            "name" => "Andreas Sibua",
            "email" => "andreassibua@gmail.com",
            "password" => bcrypt("password"),
        ]);

        // Get all permissions
        $permissions = Permission::all();

        // Assign all permissions to admin role
        $role = Role::find(1);

        // sync permissions to role
        $role->syncPermissions($permissions);

        // assign role to user
        $user->assignRole($role);
    }
}
