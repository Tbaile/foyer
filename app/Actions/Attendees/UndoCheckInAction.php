<?php

namespace App\Actions\Attendees;

use App\Models\Attendee;

class UndoCheckInAction
{
    /**
     * Take back a check-in made by mistake.
     */
    public function handle(Attendee $attendee): void
    {
        $attendee->forceFill(['checked_in_at' => null, 'checked_in_by' => null])->save();
    }
}
