<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = User::updateOrCreate([
            'email' => 'admin@admin.com'
        ], [
            'name' => 'AdminUser',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $allPermissions = Permission::where('guard_name', 'web')->get();
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        $superAdminRole->syncPermissions($allPermissions);

        $admin->syncRoles([$superAdminRole]);

        $admin->syncPermissions($allPermissions);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->info('Super Admin created with Success.');
    }
}
