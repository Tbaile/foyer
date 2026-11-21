<?php

namespace App\Actions\Attendees;

use App\Models\Attendee;

class DeleteAttendeeAction
{
    /**
     * Delete an attendee. A later import of the Eventbrite export adds them back if they're still in it.
     */
    public function handle(Attendee $attendee): void
    {
        $attendee->delete();
    }
}
