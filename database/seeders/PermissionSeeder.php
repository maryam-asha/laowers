<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Permission names match the frontend menu `permission` values.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'User',
            'Member',
            'Post',
            'Category',
            'Law',
            'Question',
            'Admin',
            'Note',
            'Setting',
        ];

        $legacyMap = [
            'UserPermission' => 'User',
            'MemberPermission' => 'Member',
            'PostPermission' => 'Post',
            'CategoryPermission' => 'Category',
            'LawPermission' => 'Law',
            'QuestionPermission' => 'Question',
            'AdminPermission' => 'Admin',
            'SettingPermission' => 'Setting',
            'NotePermission' => 'Note',
        ];

        foreach ($legacyMap as $oldName => $newName) {
            $legacy = Permission::query()
                ->where('name', $oldName)
                ->where('guard_name', 'Admin')
                ->first();

            if (!$legacy) {
                continue;
            }

            $existing = Permission::query()
                ->where('name', $newName)
                ->where('guard_name', 'Admin')
                ->first();

            if ($existing) {
                $legacy->delete();
            } else {
                $legacy->update(['name' => $newName]);
            }
        }

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate([
                'name' => $permission,
                'guard_name' => 'Admin',
            ]);
        }

        Permission::query()
            ->where('guard_name', 'Admin')
            ->whereNotIn('name', $permissions)
            ->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
