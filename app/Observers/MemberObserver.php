<?php

namespace App\Observers;

use App\Models\Member;
use App\Traits\FileTrait;

class MemberObserver
{
    use FileTrait;
    /**
     * Handle the User "created" event.
     */
    public function created(Member $member): void
    {
      //
    }




    /**
     * Handle the User "updated" event.
     */
    public function updating(Member $member): void
    {

        //

    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(Member $member): void
    {
        $image = $member->getRawOriginal('image');
        if ($image) {
            $this->deleteFile($image);
        }
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(Member $member): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(Member $member): void
    {
        //
    }


}
