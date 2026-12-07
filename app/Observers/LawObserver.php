<?php

namespace App\Observers;

use App\Models\Law;
use App\Traits\FileTrait;
use Illuminate\Support\Str;

class LawObserver
{
    use FileTrait;
    /**
     * Handle the User "created" event.
     */
    public function created(Law $law): void
    {
        //
    }




    /**
     * Handle the User "updated" event.
     */
    public function updating(Law $law): void
    {

        //

    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(Law $law): void
    {
        $file = Str::after($law->file, '/storage/');
        $this->deleteFile($file);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(Law $law): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(Law $law): void
    {
        //
    }


}
