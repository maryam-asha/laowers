<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = Admin::withoutEvents(function () {
            return Admin::query()->updateOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'admin',
                    'password' => 'password',
                    'type' => 'admin',
                    'open' => true,
                ]
            );
        });

        $permissions = Permission::query()
            ->where('guard_name', 'Admin')
            ->pluck('name')
            ->all();

        $admin->syncPermissions($permissions);
    }
}
