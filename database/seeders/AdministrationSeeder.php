<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdministrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $ownerRole = Role::create(['name' => 'owner','display_name' => 'Project Owner', 'description' => 'User is the owner of a given project']);
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator','description'=>'Administration ']);
        $userRole = Role::create(['name' => 'employe', 'display_name' => 'Employee','description'=>'Employe the project']);
        $userRole = Role::create(['name' => 'user', 'display_name' => 'Normal User','description'=>'user or customer ']);

        // Permissions
        $manageUsers = Permission::create(['name' => 'manage-users']);
        $viewPosts   = Permission::create(['name' => 'view-posts']);

        // Admin User
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',

            'password' => Hash::make('password'),
        ]);

        $admin->attachRole($adminRole);
        $admin->attachPermission($manageUsers);

        // Normal User
        $user = User::create([
            'name' => 'Normal User',
            'email' => 'user@user.com',
            'password' => Hash::make('password'),
        ]);

        $user->attachRole($userRole);
        $user->attachPermission($viewPosts);
        
        if (method_exists($admin, 'addRole')) {
            $admin->addRole('admin');
        }
    }
}
