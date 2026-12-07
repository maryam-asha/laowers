<?php

namespace App\Observers;

use App\Models\Admin;
use Spatie\Permission\Models\Permission;

class AdminObserver
{

    /**
     * Handle the User "created" event.
     */
    public function created(Admin $admin): void
    {
        $permissionIds = request()->input('permissions');
        if (!is_array($permissionIds) || $permissionIds === []) {
            return;
        }

        $permissions = Permission::whereIn('id', $permissionIds)->pluck('name');
        $admin->givePermissionTo($permissions);
    }




    /**
     * Handle the User "updated" event.
     */
    public function updating(Admin $admin): void
    {

        //

    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(Admin $admin): void
    {
       //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(Admin $admin): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(Admin $admin): void
    {
        //
    }



}
