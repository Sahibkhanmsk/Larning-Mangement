<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        \Spatie\Permission\Models\Permission::create(['name' => 'manage courses']);
        \Spatie\Permission\Models\Permission::create(['name' => 'manage users']);
        \Spatie\Permission\Models\Permission::create(['name' => 'enroll courses']);
        \Spatie\Permission\Models\Permission::create(['name' => 'view courses']);

        // create roles and assign existing permissions
        $role1 = \Spatie\Permission\Models\Role::create(['name' => 'student']);
        $role1->givePermissionTo('enroll courses');
        $role1->givePermissionTo('view courses');

        $role2 = \Spatie\Permission\Models\Role::create(['name' => 'teacher']);
        $role2->givePermissionTo('manage courses');
        $role2->givePermissionTo('view courses');

        $role3 = \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        $role3->givePermissionTo(\Spatie\Permission\Models\Permission::all());
    }
}
