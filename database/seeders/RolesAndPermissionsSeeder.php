<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'users.manage',
            'orders.manage',
            'catalog.manage',
            'coupons.manage',
            'comments.moderate',
            'notifications.send',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $admin = Role::findOrCreate('admin');
        $staff = Role::findOrCreate('staff');
        $support = Role::findOrCreate('support');

        $admin->syncPermissions($permissions);
        $staff->syncPermissions([
            'orders.manage',
            'catalog.manage',
            'comments.moderate',
            'notifications.send',
        ]);
        $support->syncPermissions([
            'orders.manage',
            'comments.moderate',
        ]);

        User::query()->where('is_superuser', true)->each(function (User $user) {
            $user->assignRole('admin');
        });

        User::query()->where('is_staff', true)->where('is_superuser', false)->each(function (User $user) {
            $user->assignRole('staff');
        });
    }
}
